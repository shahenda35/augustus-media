import { defineStore } from "pinia";
import api from "../api/axios";

export const usePostsStore = defineStore("posts", {
  state: () => ({
    posts: [],
    trendingPosts: [],
    currentPost: null,
    loading: false,
    error: null,
    pagination: {
      current_page: 1,
      last_page: 1,
      per_page: 10,
      total: 0
    }
  }),
  
  getters: {
    publishedPosts: (state) => state.posts.filter(post => post.status === 'published'),
  },
  
  actions: {
    async fetchPosts(params = {}) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.get('/posts', { params });
        
        if (response.data.data) {
          this.posts = response.data.data;
          this.pagination = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            per_page: response.data.per_page,
            total: response.data.total
          };
        } else {
          this.posts = response.data;
        }
        
        return { success: true, data: this.posts };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch posts';
        console.error('Error fetching posts:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async fetchPost(id) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.get(`/posts/${id}`);
        this.currentPost = response.data.data || response.data;
        return { success: true, data: this.currentPost };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch post';
        console.error('Error fetching post:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async fetchTrendingPosts() {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.get('/trending');
        this.trendingPosts = response.data.data || response.data;
        return { success: true, data: this.trendingPosts };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch trending posts';
        console.error('Error fetching trending posts:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async createPost(postData) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.post('/posts', postData);
        const newPost = response.data.data || response.data;
        this.posts.unshift(newPost);
        return { success: true, data: newPost };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to create post';
        console.error('Error creating post:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async updatePost(id, postData) {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await api.put(`/posts/${id}`, postData);
        const updatedPost = response.data.data || response.data;
        
        const index = this.posts.findIndex(post => post.id === id);
        if (index !== -1) {
          this.posts[index] = updatedPost;
        }
        
        if (this.currentPost?.id === id) {
          this.currentPost = updatedPost;
        }
        
        return { success: true, data: updatedPost };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to update post';
        console.error('Error updating post:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    async deletePost(id) {
      this.loading = true;
      this.error = null;
      
      try {
        await api.delete(`/posts/${id}`);
        
        this.posts = this.posts.filter(post => post.id !== id);
        
        if (this.currentPost?.id === id) {
          this.currentPost = null;
        }
        
        return { success: true };
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to delete post';
        console.error('Error deleting post:', error);
        return { success: false, error: this.error };
      } finally {
        this.loading = false;
      }
    },

    clearError() {
      this.error = null;
    },

    setCurrentPost(post) {
      this.currentPost = post;
    }
  }
});