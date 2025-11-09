<template>
  <div class="p-6 max-w-5xl mx-auto">
    <div class="mb-8">
      <h2 class="text-3xl font-bold mb-4">📰 Latest News</h2>

      <!-- Search Bar -->
      <div class="flex gap-3 mb-6">
        <div class="flex-1 relative">
          <input
            v-model="search"
            @keyup.enter="searchPosts"
            type="text"
            placeholder="Search news by title..."
            class="w-full border border-gray-300 p-3 pl-10 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
          />
          <svg
            class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
        </div>
        <button
          @click="searchPosts"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition"
        >
          Search
        </button>
        <button
          v-if="search"
          @click="clearSearch"
          class="bg-gray-500 text-white px-4 py-3 rounded-lg hover:bg-gray-600 transition"
        >
          Clear
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div
        class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"
      ></div>
      <p class="mt-2 text-gray-600">Loading news...</p>
    </div>

    <!-- No Results -->
    <div v-else-if="posts.length === 0" class="text-center py-12">
      <p class="text-gray-500 text-lg">
        {{
          search ? `No results found for "${search}"` : "No news articles found"
        }}
      </p>
    </div>

    <!-- News Grid -->
    <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
      <PostCard
        v-for="post in posts"
        :key="post.id"
        :post="post"
        @edit="handleEditPost"
        @delete="handleDeletePost"
      />
    </div>

    <!-- Simple Pagination -->
    <div
      v-if="pagination && pagination.last_page > 1"
      class="mt-8 flex justify-center items-center gap-4"
    >
      <!-- Left Arrow -->
      <button
        @click="goToPage(pagination.current_page - 1)"
        :disabled="pagination.current_page === 1"
        :class="[
          'p-3 rounded-lg transition-colors',
          pagination.current_page === 1
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-blue-600 text-white hover:bg-blue-700',
        ]"
      >
        <svg
          class="w-5 h-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 19l-7-7 7-7"
          />
        </svg>
      </button>

      <!-- Page Numbers -->
      <div class="flex items-center gap-3">
        <span class="text-gray-600 font-medium">
          Page {{ pagination.current_page }} of {{ pagination.last_page }}
        </span>
      </div>

      <!-- Right Arrow -->
      <button
        @click="goToPage(pagination.current_page + 1)"
        :disabled="pagination.current_page === pagination.last_page"
        :class="[
          'p-3 rounded-lg transition-colors',
          pagination.current_page === pagination.last_page
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-blue-600 text-white hover:bg-blue-700',
        ]"
      >
        <svg
          class="w-5 h-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5l7 7-7 7"
          />
        </svg>
      </button>
    </div>

    <!-- Edit Post Modal -->
    <PostEditModal
      :show="showEditModal"
      :post="selectedPost"
      @close="closeEditModal"
      @updated="handlePostUpdated"
    />

    <!-- Create Post Modal -->
    <PostCreateModal
      :show="showCreateModal"
      @close="closeCreateModal"
      @created="handlePostCreated"
    />

    <!-- Delete Confirmation Modal -->
    <DeleteConfirmModal
      :show="showDeleteModal"
      :post-title="postToDelete?.title"
      :post-id="postToDelete?.id"
      @close="closeDeleteModal"
      @confirm="confirmDelete"
    />

    <!-- Floating Action Button for Editors -->
    <button
      v-if="auth.canManagePosts"
      @click="showCreateModal = true"
      class="fixed bottom-6 right-6 bg-green-600 hover:bg-green-700 text-white p-4 rounded-full shadow-lg transition-colors z-40"
    >
      <svg
        class="w-6 h-6"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M12 4v16m8-8H4"
        />
      </svg>
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import api from "../api/axios";
import { useAuthStore } from "../store/auth";
import PostCard from "../components/PostCard.vue";
import PostEditModal from "../components/PostEditModal.vue";
import PostCreateModal from "../components/PostCreateModal.vue";
import DeleteConfirmModal from "../components/DeleteConfirmModal.vue";

const posts = ref([]);
const search = ref("");
const loading = ref(false);
const pagination = ref(null);
const currentPage = ref(1);
const showEditModal = ref(false);
const selectedPost = ref(null);
const showCreateModal = ref(false);
const showDeleteModal = ref(false);
const postToDelete = ref(null);
const auth = useAuthStore();

const fetchPosts = async (page = 1) => {
  loading.value = true;
  try {
    const params = { page };
    if (search.value) {
      params.q = search.value;
    }

    const res = await api.get("/posts", { params });

    posts.value = res.data.data;

    pagination.value = {
      current_page: res.data.current_page || res.data.meta?.current_page || 1,
      last_page: res.data.last_page || res.data.meta?.last_page || 1,
      total: res.data.total || res.data.meta?.total || 0,
    };

    currentPage.value = page;
  } catch (error) {
    console.error("Error fetching posts:", error);
  } finally {
    loading.value = false;
  }
};

const searchPosts = () => {
  currentPage.value = 1;
  fetchPosts(1);
};

const clearSearch = () => {
  search.value = "";
  currentPage.value = 1;
  fetchPosts(1);
};

const goToPage = (page) => {
  if (
    page !== "..." &&
    page !== pagination.value.current_page &&
    page >= 1 &&
    page <= pagination.value.last_page
  ) {
    fetchPosts(page);
  }
};

const handleEditPost = (post) => {
  selectedPost.value = post;
  showEditModal.value = true;
};

const closeEditModal = () => {
  showEditModal.value = false;
  selectedPost.value = null;
};

const handlePostUpdated = (updatedPost) => {
  const index = posts.value.findIndex((p) => p.id === updatedPost.id);
  if (index !== -1) {
    posts.value[index] = updatedPost;
  }
};

const handleDeletePost = (post) => {
  postToDelete.value = post;
  showDeleteModal.value = true;
};

const closeDeleteModal = () => {
  showDeleteModal.value = false;
  postToDelete.value = null;
};

const confirmDelete = async (postId) => {
  try {
    await api.delete(`/posts/${postId}`);
    posts.value = posts.value.filter((p) => p.id !== postId);
    closeDeleteModal();
  } catch (error) {
    console.error("Error deleting post:", error);
    alert(error.response?.data?.message || "Failed to delete post");
    closeDeleteModal();
  }
};

const closeCreateModal = () => {
  showCreateModal.value = false;
};

const handlePostCreated = (newPost) => {
  posts.value.unshift(newPost);
  showCreateModal.value = false;
};

onMounted(() => fetchPosts());
</script>
