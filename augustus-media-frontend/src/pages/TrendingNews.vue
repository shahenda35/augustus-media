<template>
  <div class="p-6 max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">📈 Trending News</h2>
    <p class="text-gray-600 mb-6">Most viewed articles this week</p>

    <div v-if="loading" class="text-center py-8">
      <div
        class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"
      ></div>
      <p class="mt-2 text-gray-600">Loading trending news...</p>
    </div>

    <div v-else-if="posts.length === 0" class="text-center py-12">
      <p class="text-gray-500 text-lg">No trending news found</p>
    </div>

    <div v-else class="space-y-6">
      <div
        v-for="(post, index) in posts"
        :key="post.id"
        class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow p-6 flex gap-4"
      >
        <div
          class="shrink-0 w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-lg"
        >
          {{ index + 1 }}
        </div>

        <div class="flex-1">
          <router-link :to="`/post/${post.id}`" class="block">
            <h3
              class="font-bold text-xl mb-2 hover:text-blue-600 transition-colors"
            >
              {{ post.title }}
            </h3>
            <p class="text-gray-600 mb-3 line-clamp-2">
              {{ post.short_description }}
            </p>
            <div class="flex items-center gap-4 text-sm text-gray-500">
              <span>👁️ {{ post.views }} views</span>
              <span>📅 {{ formatDate(post.published_at) }}</span>
            </div>
          </router-link>

          <div
            v-if="canEditPost(post)"
            class="mt-3 pt-3 border-t border-gray-200 flex gap-2"
          >
            <button
              @click="handleEditPost(post)"
              class="bg-blue-600 text-white text-sm py-1 px-3 rounded hover:bg-blue-700 transition-colors"
            >
              ✏️ Edit
            </button>
            <button
              @click="handleDeletePost(post)"
              class="bg-red-600 text-white text-sm py-1 px-3 rounded hover:bg-red-700 transition-colors"
            >
              🗑️ Delete
            </button>
          </div>
        </div>

        <div v-if="post.image" class="shrink-0">
          <img
            :src="post.image"
            :alt="post.title"
            class="w-24 h-24 object-cover rounded-lg"
          />
        </div>
      </div>
    </div>

    <PostEditModal
      :show="showEditModal"
      :post="selectedPost"
      @close="closeEditModal"
      @updated="handlePostUpdated"
    />

    <DeleteConfirmModal
      :show="showDeleteModal"
      :post-title="postToDelete?.title"
      :post-id="postToDelete?.id"
      @close="closeDeleteModal"
      @confirm="confirmDelete"
    />
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import api from "../api/axios";
import { useAuthStore } from "../store/auth";
import PostEditModal from "../components/PostEditModal.vue";
import DeleteConfirmModal from "../components/DeleteConfirmModal.vue";

const posts = ref([]);
const loading = ref(true);
const showEditModal = ref(false);
const selectedPost = ref(null);
const showDeleteModal = ref(false);
const postToDelete = ref(null);
const auth = useAuthStore();

const canEditPost = (post) => {
  if (!auth.isLoggedIn) return false;
  return auth.isAdmin || (auth.isEditor && post.user_id === auth.user.id);
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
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

onMounted(async () => {
  try {
    const res = await api.get("/trending");
    posts.value = res.data.data;
  } catch (error) {
    console.error("Error fetching trending posts:", error);
  } finally {
    loading.value = false;
  }
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
