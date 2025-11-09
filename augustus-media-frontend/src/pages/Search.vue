<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Search News</h1>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
      <div class="flex gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search news by title..."
          class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          @keyup.enter="performSearch"
        />
        <button
          @click="performSearch"
          :disabled="!searchQuery.trim()"
          class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white px-6 py-2 rounded-lg transition-colors"
        >
          Search
        </button>
      </div>
    </div>

    <div v-if="loading" class="text-center py-12">
      <div
        class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"
      ></div>
      <p class="mt-4 text-gray-600">Searching...</p>
    </div>

    <div v-else-if="searchResults.length > 0">
      <h2 class="text-xl font-semibold text-gray-900 mb-6">
        Search Results ({{ searchResults.length }} found)
      </h2>
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article
          v-for="post in searchResults"
          :key="post.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
        >
          <img
            v-if="post.image"
            :src="post.image"
            :alt="post.title"
            class="w-full h-48 object-cover"
          />
          <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
              {{ post.title }}
            </h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
              {{ post.short_description }}
            </p>
            <div
              class="flex items-center justify-between text-sm text-gray-500 mb-4"
            >
              <span>{{ formatDate(post.published_at) }}</span>
              <span>{{ post.views }} views</span>
            </div>
            <div class="flex items-center gap-2">
              <router-link
                :to="{ name: 'news-detail', params: { id: post.id } }"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition-colors"
              >
                Read More
              </router-link>

              <template v-if="canEditPost(post)">
                <button
                  @click="handleEditPost(post)"
                  class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm transition-colors"
                >
                  ✏️ Edit
                </button>
                <button
                  @click="handleDeletePost(post)"
                  class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-sm transition-colors"
                >
                  🗑️ Delete
                </button>
              </template>
            </div>
          </div>
        </article>
      </div>
    </div>

    <div
      v-else-if="hasSearched && searchResults.length === 0"
      class="text-center py-12"
    >
      <div class="text-gray-400 mb-4">
        <svg
          class="mx-auto h-16 w-16"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
      </div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No results found</h3>
      <p class="text-gray-600">
        Try adjusting your search terms or browse our latest news.
      </p>
      <router-link
        to="/"
        class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition-colors"
      >
        Browse Latest News
      </router-link>
    </div>

    <div v-else class="text-center py-12">
      <div class="text-gray-400 mb-4">
        <svg
          class="mx-auto h-16 w-16"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
      </div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">Search for news</h3>
      <p class="text-gray-600">
        Enter keywords to find relevant news articles.
      </p>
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

<script>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "../store/auth";
import api from "../api/axios";
import PostEditModal from "../components/PostEditModal.vue";
import DeleteConfirmModal from "../components/DeleteConfirmModal.vue";

export default {
  name: "Search",
  components: {
    PostEditModal,
    DeleteConfirmModal,
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const auth = useAuthStore();

    const searchQuery = ref("");
    const searchResults = ref([]);
    const loading = ref(false);
    const hasSearched = ref(false);
    const showEditModal = ref(false);
    const selectedPost = ref(null);
    const showDeleteModal = ref(false);
    const postToDelete = ref(null);

    const canEditPost = (post) => {
      if (!auth.isLoggedIn) return false;
      return auth.isAdmin || (auth.isEditor && post.user_id === auth.user.id);
    };

    const performSearch = async () => {
      if (!searchQuery.value.trim()) return;

      loading.value = true;
      hasSearched.value = true;

      try {
        const response = await api.get("/posts", {
          params: {
            q: searchQuery.value,
            published_only: true,
          },
        });
        searchResults.value = response.data.data || response.data;

        router.push({
          name: "search",
          query: { q: searchQuery.value },
        });
      } catch (error) {
        console.error("Search error:", error);
        searchResults.value = [];
      } finally {
        loading.value = false;
      }
    };

    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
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
      const index = searchResults.value.findIndex(
        (p) => p.id === updatedPost.id
      );
      if (index !== -1) {
        searchResults.value[index] = updatedPost;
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
        searchResults.value = searchResults.value.filter(
          (p) => p.id !== postId
        );
        closeDeleteModal();
      } catch (error) {
        console.error("Error deleting post:", error);
        alert(error.response?.data?.message || "Failed to delete post");
        closeDeleteModal();
      }
    };

    onMounted(() => {
      if (route.query.q) {
        searchQuery.value = route.query.q;
        performSearch();
      }
    });

    return {
      searchQuery,
      searchResults,
      loading,
      hasSearched,
      showEditModal,
      selectedPost,
      showDeleteModal,
      postToDelete,
      canEditPost,
      performSearch,
      formatDate,
      handleEditPost,
      closeEditModal,
      handlePostUpdated,
      handleDeletePost,
      closeDeleteModal,
      confirmDelete,
    };
  },
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
