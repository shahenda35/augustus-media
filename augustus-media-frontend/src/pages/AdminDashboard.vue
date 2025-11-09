<template>
  <div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">🔧 Admin Dashboard</h1>
    <p class="text-gray-600 mb-8">
      Welcome {{ auth.user.name }}! Manage your content and users from here.
    </p>

    <div class="flex gap-4 mb-8">
      <button @click="activeTab = 'posts'" :class="tabClass('posts')">
        📰 Manage Posts
      </button>

      <button
        v-if="auth.user.role === 'admin'"
        @click="activeTab = 'users'"
        :class="tabClass('users')"
      >
        👤 Manage Users
      </button>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <ManagePosts v-if="activeTab === 'posts'" />
      <ManageUsers
        v-else-if="activeTab === 'users' && auth.user.role === 'admin'"
      />
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useAuthStore } from "../store/auth";
import ManagePosts from "./ManagePosts.vue";
import ManageUsers from "./ManageUsers.vue";

const auth = useAuthStore();
const activeTab = ref("posts");

const tabClass = (tab) =>
  `px-6 py-3 rounded-lg font-medium transition ${
    activeTab.value === tab
      ? "bg-blue-600 text-white shadow"
      : "bg-gray-200 text-gray-700 hover:bg-gray-300"
  }`;
</script>
