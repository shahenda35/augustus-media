import { defineStore } from "pinia";
import api from "../api/axios";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user")) || null,
    token: localStorage.getItem("token") || null,
  }),
  getters: {
    isLoggedIn: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
    isEditor: (state) => state.user?.role === 'editor',
    canManageUsers: (state) => state.user?.role === 'admin',
    canManagePosts: (state) => state.user && ['admin', 'editor'].includes(state.user.role),
  },
  actions: {
    async login(email, password) {
      try {
        const res = await api.post("/login", { email, password });
        this.user = res.data.user;
        this.token = res.data.token;
        localStorage.setItem("token", this.token);
        localStorage.setItem("user", JSON.stringify(this.user));
        
        api.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
        
        return { success: true };
      } catch (error) {
        console.error("Login error:", error);
        return { 
          success: false, 
          message: error.response?.data?.message || 'Login failed' 
        };
      }
    },
    async logout() {
      try {
        await api.post("/logout");
      } catch (error) {
        console.error("Logout error:", error);
      } finally {
        this.user = null;
        this.token = null;
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        delete api.defaults.headers.common['Authorization'];
      }
    },
    initializeAuth() {
      if (this.token) {
        api.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
      }
    }
  },
});
