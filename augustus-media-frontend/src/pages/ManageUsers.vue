<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Manage Users</h2>

    <button
      @click="showForm = true"
      class="bg-green-600 text-white px-3 py-1 mb-4 rounded"
    >
      + New User
    </button>

    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="p-2 border">Name</th>
          <th class="p-2 border">Email</th>
          <th class="p-2 border">Role</th>
          <th class="p-2 border">Active</th>
          <th class="p-2 border w-32">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="u in users" :key="u.id" class="hover:bg-gray-50">
          <td class="border p-2">{{ u.name }}</td>
          <td class="border p-2">{{ u.email }}</td>
          <td class="border p-2">{{ u.role }}</td>
          <td class="border p-2">{{ u.is_active ? "✅" : "❌" }}</td>
          <td class="border p-2 text-center">
            <button
              @click="editUser(u)"
              class="text-blue-600 mr-2 hover:text-blue-800"
            >
              Edit
            </button>
            <button
              @click="showDeleteConfirmation(u)"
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
          ({{ pagination.total }} total users)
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
          Are you sure you want to delete user "{{ userToDelete?.name }}"? This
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

    <!-- User Form -->
    <div
      v-if="showForm"
      class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center"
    >
      <div class="bg-white p-6 rounded shadow w-96">
        <h3 class="text-lg font-semibold mb-3">
          {{ isEditing ? "Edit User" : "Create User" }}
        </h3>
        <form @submit.prevent="saveUser">
          <input
            v-model="form.name"
            placeholder="Name"
            class="border w-full p-2 mb-2 rounded"
            required
          />
          <input
            v-model="form.email"
            placeholder="Email"
            class="border w-full p-2 mb-2 rounded"
            required
          />
          <select v-model="form.role" class="border w-full p-2 mb-2 rounded">
            <option value="editor">Editor</option>
            <option value="admin">Admin</option>
          </select>
          <label class="flex items-center gap-2 mb-3">
            <input type="checkbox" v-model="form.is_active" />
            Active
          </label>
          <input
            v-if="!isEditing"
            v-model="form.password"
            type="password"
            placeholder="Password (required)"
            :class="[
              'border w-full p-2 mb-1 rounded',
              form.password && !passwordValidationResults.valid
                ? 'border-red-500 bg-red-50'
                : form.password && passwordValidationResults.valid
                ? 'border-green-500 bg-green-50'
                : 'border-gray-300',
            ]"
            required
          />
          <input
            v-else
            v-model="form.password"
            type="password"
            placeholder="Password (leave empty to keep current)"
            :class="[
              'border w-full p-2 mb-1 rounded',
              form.password && !passwordValidationResults.valid
                ? 'border-red-500 bg-red-50'
                : form.password && passwordValidationResults.valid
                ? 'border-green-500 bg-green-50'
                : 'border-gray-300',
            ]"
          />

          <!-- Password Requirements & Validation -->
          <div class="mb-3">
            <div v-if="!form.password" class="text-xs text-gray-600">
              Password requirements: 8+ characters, uppercase, lowercase,
              number, special character
            </div>

            <!-- Real-time validation feedback -->
            <div v-else-if="!passwordValidationResults.valid" class="text-xs">
              <div class="text-red-600 font-medium mb-1">
                Password requirements not met:
              </div>
              <ul class="list-disc list-inside text-red-600 space-y-1">
                <li
                  v-for="error in passwordValidationResults.errors"
                  :key="error"
                >
                  {{ error }}
                </li>
              </ul>
            </div>

            <div v-else class="text-xs text-green-600 font-medium">
              ✓ Password meets all requirements
            </div>
          </div>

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
              :disabled="!isEditing && !passwordValidationResults.valid"
              :class="[
                'px-3 py-1 rounded',
                !isEditing && !passwordValidationResults.valid
                  ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                  : 'bg-blue-600 text-white hover:bg-blue-700',
              ]"
            >
              Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from "vue";
import api from "../api/axios";

const users = ref([]);
const showForm = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const saving = ref(false);
const showDeleteModal = ref(false);
const userToDelete = ref(null);
const pagination = ref(null);
const currentPage = ref(1);
const passwordErrors = ref([]);

const form = ref({
  name: "",
  email: "",
  password: "",
  role: "editor",
  is_active: true,
});

const passwordValidationResults = computed(() => {
  const password = form.value.password;
  if (!password && isEditing.value) return { valid: true, errors: [] };
  if (!password) return { valid: false, errors: ["Password is required"] };

  const errors = [];

  if (password.length < 8) {
    errors.push("Must be at least 8 characters long");
  }

  if (!/[A-Z]/.test(password)) {
    errors.push("Must contain at least one uppercase letter");
  }

  if (!/[a-z]/.test(password)) {
    errors.push("Must contain at least one lowercase letter");
  }

  if (!/[0-9]/.test(password)) {
    errors.push("Must contain at least one number");
  }

  if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
    errors.push("Must contain at least one special character");
  }

  return {
    valid: errors.length === 0,
    errors: errors,
  };
});

watch(
  () => showForm.value,
  (newValue) => {
    if (!newValue) {
      passwordErrors.value = [];
    }
  }
);

async function fetchUsers(page = 1) {
  try {
    const res = await api.get("/users", { params: { page } });
    users.value = res.data.data || res.data;

    pagination.value = {
      current_page: res.data.current_page || res.data.meta?.current_page || 1,
      last_page: res.data.last_page || res.data.meta?.last_page || 1,
      total: res.data.total || res.data.meta?.total || 0,
    };

    currentPage.value = page;
  } catch (error) {
    alert("Failed to fetch users. Please refresh the page.");
  }
}

function editUser(user) {
  Object.assign(form.value, user);
  editingId.value = user.id;
  isEditing.value = true;
  showForm.value = true;
}

function goToPage(page) {
  if (
    page >= 1 &&
    pagination.value &&
    page !== pagination.value.current_page &&
    page <= pagination.value.last_page
  ) {
    fetchUsers(page);
  }
}

async function saveUser() {
  try {
    const userData = { ...form.value };

    if (!isEditing.value || userData.password) {
      if (!passwordValidationResults.value.valid) {
        return;
      }
    }

    if (isEditing.value && !userData.password) {
      delete userData.password;
    }

    userData.is_active =
      userData.is_active === true ||
      userData.is_active === "true" ||
      userData.is_active === 1;

    let response;
    if (isEditing.value) {
      response = await api.put(`/users/${editingId.value}`, userData);
    } else {
      if (!userData.password) {
        return;
      }
      response = await api.post("/users", userData);
    }

    resetForm();
    await fetchUsers(currentPage.value);
  } catch (error) {
    if (error.response) {
      if (error.response.status === 422 && error.response.data.errors) {
        const errors = Object.values(error.response.data.errors).flat();
        alert(`Validation Error:\n${errors.join("\n")}`);
      } else {
        alert(`Error: ${error.response.data.message || "Failed to save user"}`);
      }
    } else {
      alert("Network error. Please try again.");
    }
  }
}

function showDeleteConfirmation(user) {
  userToDelete.value = user;
  showDeleteModal.value = true;
}

function cancelDelete() {
  showDeleteModal.value = false;
  userToDelete.value = null;
}

async function confirmDelete() {
  if (userToDelete.value) {
    try {
      await api.delete(`/users/${userToDelete.value.id}`);
      await fetchUsers(currentPage.value);
      showDeleteModal.value = false;
      userToDelete.value = null;
    } catch (error) {
      alert("Failed to delete user. Please try again.");
    }
  }
}

function resetForm() {
  showForm.value = false;
  isEditing.value = false;
  editingId.value = null;
  form.value = {
    name: "",
    email: "",
    password: "",
    role: "editor",
    is_active: true,
  };
}

onMounted(fetchUsers);
</script>
