<template>
  <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow p-4">
    <router-link :to="`/post/${post.id}`" class="block">
      <img
        v-if="post.image"
        :src="post.image"
        :alt="post.title"
        class="w-full h-48 object-cover mb-3 rounded-lg"
      />
      <div class="space-y-3">
        <h3
          class="font-bold text-lg line-clamp-2 hover:text-blue-600 transition-colors"
        >
          {{ post.title }}
        </h3>
        <p class="text-gray-600 text-sm line-clamp-3">
          {{ post.short_description }}
        </p>

        <div class="flex items-center justify-between text-xs text-gray-500">
          <div class="flex items-center gap-3">
            <span class="flex items-center gap-1">
              👁️ {{ post.views || 0 }}
            </span>
            <span v-if="post.published_at">
              📅 {{ formatDate(post.published_at) }}
            </span>
          </div>
          <span v-if="post.status" :class="statusClass(post.status)">
            {{ post.status }}
          </span>
        </div>
      </div>
    </router-link>

    <div
      v-if="canEditPost"
      class="mt-3 pt-3 border-t border-gray-200 flex gap-2"
    >
      <button
        @click="editPost"
        class="flex-1 bg-blue-600 text-white text-sm py-2 px-3 rounded hover:bg-blue-700 transition-colors"
      >
        ✏️ Edit
      </button>
      <button
        @click="deletePost"
        class="flex-1 bg-red-600 text-white text-sm py-2 px-3 rounded hover:bg-red-700 transition-colors"
      >
        🗑️ Delete
      </button>
    </div>

    <div
      v-if="isOwner && auth.isLoggedIn"
      class="mt-2 text-xs text-blue-600 font-medium"
    >
      📝 Your post
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useAuthStore } from "../store/auth";
import { usePostsStore } from "../store/posts";

const props = defineProps({ post: Object });
const emit = defineEmits(["edit", "delete"]);

const auth = useAuthStore();
const postsStore = usePostsStore();

const isOwner = computed(() => {
  return auth.user && props.post.user_id === auth.user.id;
});

const canEditPost = computed(() => {
  if (!auth.isLoggedIn) return false;
  return auth.isAdmin || (auth.isEditor && isOwner.value);
});

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
  });
};

const statusClass = (status) => {
  return status === "published"
    ? "text-green-600 font-medium"
    : "text-orange-600 font-medium";
};

const editPost = (event) => {
  event.preventDefault();
  event.stopPropagation();
  emit("edit", props.post);
};

const deletePost = (event) => {
  event.preventDefault();
  event.stopPropagation();
  emit("delete", props.post);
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
