<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
    @click="closeModal"
  >
    <div
      class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"
      @click.stop
    >
      <h3 class="text-xl font-semibold mb-4">Edit Post</h3>

      <div
        v-if="errorMessage"
        class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg"
      >
        {{ errorMessage }}
      </div>

      <form @submit.prevent="savePost" class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">
            Title <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.title"
            type="text"
            :class="[
              'w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
              errors.title ? 'border-red-500 bg-red-50' : 'border-gray-300',
            ]"
            required
          />
          <p v-if="errors.title" class="text-red-500 text-sm mt-1">
            {{ errors.title[0] }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">
            Short Description <span class="text-red-500">*</span>
          </label>
          <textarea
            v-model="form.short_description"
            :class="[
              'w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
              errors.short_description
                ? 'border-red-500 bg-red-50'
                : 'border-gray-300',
            ]"
            rows="3"
            placeholder="Enter a brief description of your post..."
          ></textarea>
          <p v-if="errors.short_description" class="text-red-500 text-sm mt-1">
            {{ errors.short_description[0] }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">
            Content <span class="text-gray-400">(optional for drafts)</span>
          </label>
          <textarea
            v-model="form.content"
            :class="[
              'w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
              errors.content ? 'border-red-500 bg-red-50' : 'border-gray-300',
            ]"
            rows="6"
            placeholder="Write your post content here..."
          ></textarea>
          <p v-if="errors.content" class="text-red-500 text-sm mt-1">
            {{ errors.content[0] }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">
            Featured Image <span class="text-gray-400">(optional)</span>
          </label>

          <div v-if="post.image && !imagePreview" class="mb-3">
            <img
              :src="post.image"
              alt="Current image"
              class="max-w-xs h-32 object-cover rounded-lg border"
            />
            <p class="text-sm text-gray-600 mt-1">Current image</p>
          </div>

          <input
            ref="imageInput"
            type="file"
            accept="image/*"
            @change="handleImageChange"
            :class="[
              'w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
              errors.image ? 'border-red-500 bg-red-50' : 'border-gray-300',
            ]"
          />
          <p v-if="errors.image" class="text-red-500 text-sm mt-1">
            {{ errors.image[0] }}
          </p>
          <p class="text-gray-500 text-sm mt-1">
            Upload a new image to replace the current one. JPG, PNG, or WebP
            format. Maximum size: 2MB.
          </p>

          <div v-if="imagePreview" class="mt-3">
            <img
              :src="imagePreview"
              alt="New image preview"
              class="max-w-xs h-32 object-cover rounded-lg border"
            />
            <p class="text-sm text-gray-600 mt-1">New image preview</p>
            <button
              type="button"
              @click="removeImage"
              class="mt-2 text-sm text-red-600 hover:text-red-800"
            >
              Remove new image
            </button>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Status</label>
          <select
            v-model="form.status"
            class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          >
            <option value="draft">Draft</option>
            <option value="published">Published</option>
          </select>
          <p class="text-gray-500 text-sm mt-1">
            Note: Content is required when publishing a post, but optional for
            drafts.
          </p>
        </div>

        <div class="flex justify-end gap-3 pt-4">
          <button
            type="button"
            @click="closeModal"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="loading"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50"
          >
            {{ loading ? "Saving..." : "Save Changes" }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";
import api from "../api/axios";

const props = defineProps({
  show: Boolean,
  post: Object,
});

const emit = defineEmits(["close", "updated"]);

const loading = ref(false);
const errors = ref({});
const errorMessage = ref("");
const imagePreview = ref(null);
const selectedImage = ref(null);

const form = ref({
  title: "",
  short_description: "",
  content: "",
  status: "draft",
});

watch(
  () => props.post,
  (newPost) => {
    if (newPost) {
      form.value = {
        title: newPost.title || "",
        short_description: newPost.short_description || "",
        content: newPost.content || "",
        status: newPost.status || "draft",
      };
      errors.value = {};
      errorMessage.value = "";
      imagePreview.value = null;
      selectedImage.value = null;
    }
  },
  { immediate: true }
);

const closeModal = () => {
  emit("close");
};

const handleImageChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    selectedImage.value = file;

    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

const removeImage = () => {
  selectedImage.value = null;
  imagePreview.value = null;
  const imageInput = document.querySelector('input[type="file"]');
  if (imageInput) {
    imageInput.value = "";
  }
};

const savePost = async () => {
  if (!props.post?.id) return;

  loading.value = true;
  errors.value = {};
  errorMessage.value = "";

  try {
    let response;

    if (selectedImage.value) {
      const formData = new FormData();
      formData.append("title", form.value.title);
      formData.append("short_description", form.value.short_description);
      formData.append("content", form.value.content || "");
      formData.append("status", form.value.status);
      formData.append("image", selectedImage.value);
      formData.append("_method", "PUT");

      response = await api.post(`/posts/${props.post.id}`, formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });
    } else {
      response = await api.put(`/posts/${props.post.id}`, form.value);
    }

    emit("updated", response.data.data);
    emit("close");
  } catch (error) {
    console.error("Error updating post:", error);

    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {};
      errorMessage.value =
        error.response.data.message || "Please fix the errors below.";
    } else {
      errorMessage.value =
        error.response?.data?.message ||
        "Failed to update post. Please try again.";
    }
  } finally {
    loading.value = false;
  }
};
</script>
