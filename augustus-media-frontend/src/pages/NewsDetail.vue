<template>
  <div class="max-w-4xl mx-auto p-6">
    <div v-if="loading" class="text-center py-12">
      <div
        class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"
      ></div>
      <p class="mt-2 text-gray-600">Loading article...</p>
    </div>

    <div
      v-else-if="post.id"
      class="bg-white rounded-lg shadow-lg overflow-hidden"
    >
      <!-- Hero Image -->
      <img
        v-if="post.image"
        :src="post.image"
        :alt="post.title"
        class="w-full h-64 md:h-80 object-cover"
      />

      <!-- Content -->
      <div class="p-6 md:p-8">
        <!-- Title -->
        <h1 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900">
          {{ post.title }}
        </h1>

        <!-- Metadata -->
        <div
          class="flex flex-wrap items-center gap-4 mb-6 text-sm text-gray-600 border-b border-gray-200 pb-4"
        >
          <span class="flex items-center gap-1">
            👁️ {{ post.views || 0 }} views
          </span>
          <span v-if="post.published_at" class="flex items-center gap-1">
            📅 {{ formatDate(post.published_at) }}
          </span>
          <span v-if="post.author" class="flex items-center gap-1">
            ✍️ {{ post.author }}
          </span>
        </div>

        <!-- Short Description -->
        <div v-if="post.short_description" class="mb-6">
          <p class="text-lg text-gray-700 font-medium leading-relaxed">
            {{ post.short_description }}
          </p>
        </div>

        <!-- Main Content -->
        <div class="prose prose-lg max-w-none" v-html="post.content"></div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <p class="text-gray-500 text-lg">Article not found</p>
      <router-link
        to="/"
        class="text-blue-600 hover:text-blue-800 mt-2 inline-block"
      >
        ← Back to News
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import api from "../api/axios";

const route = useRoute();
const post = ref({});
const loading = ref(true);

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

onMounted(async () => {
  try {
    const res = await api.get(`/posts/${route.params.id}`);
    post.value = res.data.data;
  } catch (error) {
    console.error("Error fetching post:", error);
  } finally {
    loading.value = false;
  }
});
</script>

<style scoped>
.prose {
  line-height: 1.8;
}

.prose h1,
.prose h2,
.prose h3 {
  margin-top: 1.5em;
  margin-bottom: 0.5em;
  font-weight: bold;
}

.prose p {
  margin-bottom: 1em;
}

.prose img {
  border-radius: 0.5rem;
  margin: 1em 0;
}
</style>
