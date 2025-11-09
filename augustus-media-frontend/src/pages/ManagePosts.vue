<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Manage Posts</h2>

    <div class="flex mb-4 gap-2">
      <input
        v-model="search"
        @keyup.enter="
          () => {
            currentPage.value = 1;
            fetchPosts(1);
          }
        "
        placeholder="Search title..."
        class="border rounded px-3 py-1"
      />
      <button
        @click="
          () => {
            currentPage.value = 1;
            fetchPosts(1);
          }
        "
        class="bg-blue-600 text-white px-3 py-1 rounded"
      >
        Search
      </button>
      <button
        @click="showForm = true"
        class="bg-green-600 text-white px-3 py-1 rounded"
      >
        + New Post
      </button>
    </div>

    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="p-2 border">Title</th>
          <th class="p-2 border">Author</th>
          <th class="p-2 border">Status</th>
          <th class="p-2 border">Views</th>
          <th class="p-2 border">Created</th>
          <th class="p-2 border w-32">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in posts" :key="p.id" class="hover:bg-gray-50">
          <td class="border p-2">
            <router-link
              :to="`/post/${p.id}`"
              class="text-blue-600 hover:text-blue-800 hover:underline cursor-pointer"
            >
              {{ p.title }}
            </router-link>
          </td>
          <td class="border p-2">{{ p.author || "Unknown" }}</td>
          <td class="border p-2">
            <span
              :class="{
                'bg-green-100 text-green-800 px-2 py-1 rounded text-xs':
                  p.status === 'published',
                'bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs':
                  p.status === 'draft',
              }"
            >
              {{ p.status }}
            </span>
          </td>
          <td class="border p-2">{{ p.views }}</td>
          <td class="border p-2 text-sm text-gray-600">
            {{ formatDate(p.created_at) }}
          </td>
          <td class="border p-2 text-center">
            <button
              @click="editPost(p)"
              class="text-blue-600 mr-2 hover:text-blue-800"
            >
              Edit
            </button>
            <button
              @click="showDeleteConfirmation(p)"
              class="text-red-500 hover:text-red-700"
            >
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Pagination -->
    <div
      v-if="pagination && pagination.last_page > 1"
      class="mt-6 flex justify-center items-center gap-4"
    >
      <!-- Left Arrow -->
      <button
        @click="goToPage(pagination.current_page - 1)"
        :disabled="pagination.current_page === 1"
        :class="[
          'p-2 rounded-lg transition-colors',
          pagination.current_page === 1
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-blue-600 text-white hover:bg-blue-700',
        ]"
      >
        <svg
          class="w-4 h-4"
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

      <!-- Page Info -->
      <div class="flex items-center gap-3">
        <span class="text-gray-600 font-medium text-sm">
          Page {{ pagination.current_page }} of {{ pagination.last_page }}
        </span>
        <span class="text-gray-500 text-xs">
          ({{ pagination.total }} total posts)
        </span>
      </div>

      <!-- Right Arrow -->
      <button
        @click="goToPage(pagination.current_page + 1)"
        :disabled="pagination.current_page === pagination.last_page"
        :class="[
          'p-2 rounded-lg transition-colors',
          pagination.current_page === pagination.last_page
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-blue-600 text-white hover:bg-blue-700',
        ]"
      >
        <svg
          class="w-4 h-4"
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

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white p-6 rounded shadow-lg max-w-sm w-full mx-4">
        <h3 class="text-lg font-semibold mb-4">Confirm Delete</h3>
        <p class="text-gray-600 mb-6">
          Are you sure you want to delete "{{ postToDelete?.title }}"? This
          action cannot be undone.
        </p>
        <div class="flex justify-end space-x-3">
          <button
            @click="cancelDelete"
            class="px-4 py-2 text-gray-600 hover:text-gray-800"
          >
            Cancel
          </button>
          <button
            @click="confirmDelete"
            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
          >
            Delete
          </button>
        </div>
      </div>
    </div>

    <!-- Post Form Modal -->
    <div
      v-if="showForm"
      class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center"
    >
      <div class="bg-white p-6 rounded shadow w-[28rem] relative">
        <h3 class="text-lg font-semibold mb-3">
          {{ isEditing ? "Edit Post" : "Create Post" }}
        </h3>
        <form @submit.prevent="savePost" enctype="multipart/form-data">
          <input
            v-model="form.title"
            @input="generateSlug"
            placeholder="Title"
            class="border w-full p-2 mb-2 rounded"
            required
          />
          <input
            v-model="form.slug"
            placeholder="Slug (auto-generated)"
            class="border w-full p-2 mb-2 rounded text-gray-600"
            readonly
          />
          <textarea
            v-model="form.short_description"
            placeholder="Short Description"
            class="border w-full p-2 mb-2 rounded"
          ></textarea>
          <textarea
            v-model="form.content"
            placeholder="Content"
            class="border w-full p-2 mb-2 rounded"
          ></textarea>

          <!-- Image Upload -->
          <div class="mb-3">
            <label class="block text-sm font-medium mb-1">Image</label>
            <input
              type="file"
              @change="handleFileChange"
              accept="image/*"
              class="border w-full p-2 rounded"
            />
            <div v-if="imagePreview" class="mt-2">
              <img
                :src="imagePreview"
                class="rounded w-full h-48 object-cover border"
              />
            </div>
          </div>

          <select v-model="form.status" class="border w-full p-2 mb-3 rounded">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
          </select>

          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="resetForm"
              class="px-3 py-1 bg-gray-300 rounded"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="saving"
              class="px-3 py-1 bg-blue-600 text-white rounded disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ saving ? "Saving..." : "Save" }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";

const posts = ref([]);
const search = ref("");
const showForm = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const imagePreview = ref(null);
const selectedFile = ref(null);
const saving = ref(false);
const showDeleteModal = ref(false);
const postToDelete = ref(null);
const pagination = ref(null);
const currentPage = ref(1);

const form = ref({
  title: "",
  slug: "",
  short_description: "",
  content: "",
  status: "draft",
});

async function fetchPosts(page = 1) {
  try {
    const params = {
      page,
      published_only: false,
    };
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
    alert("Failed to fetch posts. Please try again.");
  }
}

function goToPage(page) {
  if (
    page >= 1 &&
    pagination.value &&
    page !== pagination.value.current_page &&
    page <= pagination.value.last_page
  ) {
    fetchPosts(page);
  }
}

function editPost(post) {
  Object.assign(form.value, post);
  editingId.value = post.id;
  isEditing.value = true;
  showForm.value = true;
  imagePreview.value = post.image ? post.image : null;
}

function generateSlug() {
  if (!isEditing.value) {
    form.value.slug = form.value.title
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, "")
      .replace(/\s+/g, "-")
      .replace(/-+/g, "-")
      .replace(/^-|-$/g, "");
  }
}

function handleFileChange(event) {
  const file = event.target.files[0];
  if (!file) return;
  selectedFile.value = file;
  imagePreview.value = URL.createObjectURL(file);
}

async function savePost() {
  if (saving.value) return; 

  saving.value = true;
  try {
    const formData = new FormData();

    Object.entries(form.value).forEach(([key, value]) => {
      if (value !== null && value !== undefined) {
        formData.append(key, value);
      }
    });

    if (selectedFile.value) {
      formData.append("image", selectedFile.value);
    }

    let response;
    if (isEditing.value) {
      formData.append("_method", "PUT");
      response = await api.post(`/posts/${editingId.value}`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
    } else {
      response = await api.post("/posts", formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
    }

    resetForm();
    fetchPosts(currentPage.value);
  } catch (error) {
    if (error.response) {
      alert(`Error: ${error.response.data.message || "Failed to save post"}`);
    } else {
      alert("Network error. Please try again.");
    }
  } finally {
    saving.value = false;
  }
}

function showDeleteConfirmation(post) {
  postToDelete.value = post;
  showDeleteModal.value = true;
}

function cancelDelete() {
  showDeleteModal.value = false;
  postToDelete.value = null;
}

async function confirmDelete() {
  if (postToDelete.value) {
    try {
      await api.delete(`/posts/${postToDelete.value.id}`);
      fetchPosts(currentPage.value);
      showDeleteModal.value = false;
      postToDelete.value = null;
    } catch (error) {
      alert("Failed to delete post. Please try again.");
    }
  }
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

function resetForm() {
  showForm.value = false;
  isEditing.value = false;
  editingId.value = null;
  selectedFile.value = null;
  imagePreview.value = null;
  form.value = {
    title: "",
    slug: "",
    short_description: "",
    content: "",
    status: "draft",
  };
}

onMounted(fetchPosts);
</script>
