import { defineStore } from "pinia";
import api from "../api/axios";

export const useUsersStore = defineStore("users", {
  state: () => ({
    users: [],
    loading: false,
    error: null,
  }),
  
  actions: {
    async fetchUsers() {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.get('/users');
        this.users = response.data.data || response.data;
        return { success: true, data: this.users };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch users';
        console.error('Error fetching users:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async createUser(userData) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.post('/users', userData);
        const newUser = response.data.data || response.data;
        this.users.push(newUser);
        return { success: true, data: newUser };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to create user';
        console.error('Error creating user:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async updateUser(id, userData) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.put(`/users/${id}`, userData);
        const updatedUser = response.data.data || response.data;
        
        const index = this.users.findIndex(user => user.id === id);
        if (index !== -1) {
          this.users[index] = updatedUser;
        }
        
        return { success: true, data: updatedUser };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to update user';
        console.error('Error updating user:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async deleteUser(id) {
      this.loading = true;
      this.error = null;
      
      try {
        await api.delete(`/users/${id}`);
        
        this.users = this.users.filter(user => user.id !== id);
        
        return { success: true };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to delete user';
        console.error('Error deleting user:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async toggleUserStatus(id) {
      const user = this.users.find(u => u.id === id);
      if (!user) return { success: false, error: 'User not found' };
      
      return await this.updateUser(id, { 
        ...user, 
        is_active: !user.is_active 
      });
    },

    clearError() {
      this.error = null;
    }
  }
});