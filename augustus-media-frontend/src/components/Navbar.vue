<template>
  <nav class="bg-white shadow px-6 py-3 flex justify-between flex-row">
    <div class="flex items-center gap-6">
      <router-link to="/" class="font-bold text-lg"
        >📰 Augustus News</router-link
      >

      <div class="flex gap-4">
        <router-link to="/" class="text-gray-600 hover:text-blue-600"
          >Latest</router-link
        >
        <router-link to="/trending" class="text-gray-600 hover:text-blue-600"
          >Trending</router-link
        >
        <router-link to="/search" class="text-gray-600 hover:text-blue-600"
          >Search</router-link
        >
      </div>
    </div>

    <div v-if="auth.isLoggedIn" class="flex items-center gap-4">
      <div v-if="auth.user.role === 'admin'" class="flex gap-3">
        <router-link
          to="/admin"
          class="text-blue-600 hover:text-blue-800 font-medium"
        >
          🔧 Admin Panel
        </router-link>
      </div>

      <span class="text-sm">{{ auth.user.name }} ({{ auth.user.role }})</span>
      <button
        @click="logout"
        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
      >
        Logout
      </button>
    </div>

    <div v-else>
      <router-link to="/login" class="text-blue-600 hover:text-blue-800"
        >Login</router-link
      >
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from "../store/auth";
import { useRouter } from "vue-router";

const auth = useAuthStore();
const router = useRouter();

const logout = async () => {
  await auth.logout();
  router.push("/login");
};
</script>
