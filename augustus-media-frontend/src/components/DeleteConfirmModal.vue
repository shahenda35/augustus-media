<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
    @click="closeModal"
  >
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md" @click.stop>
      <div class="flex items-center mb-4">
        <div
          class="shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center"
        >
          <svg
            class="w-6 h-6 text-red-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"
            />
          </svg>
        </div>
        <div class="ml-4">
          <h3 class="text-lg font-semibold text-gray-900">Delete Post</h3>
        </div>
      </div>

      <div class="mb-6">
        <p class="text-gray-600">
          Are you sure you want to delete "{{ postTitle }}"? This action cannot
          be undone.
        </p>
      </div>

      <div class="flex justify-end gap-3">
        <button
          @click="closeModal"
          class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition"
        >
          Cancel
        </button>
        <button
          @click="confirmDelete"
          :disabled="loading"
          class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition disabled:opacity-50"
        >
          {{ loading ? "Deleting..." : "Delete" }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  show: Boolean,
  postTitle: String,
  postId: [String, Number],
});

const emit = defineEmits(["close", "confirm"]);

const loading = ref(false);

const closeModal = () => {
  if (!loading.value) {
    emit("close");
  }
};

const confirmDelete = () => {
  loading.value = true;
  emit("confirm", props.postId);
};

watch(
  () => props.show,
  (newValue) => {
    if (!newValue) {
      loading.value = false;
    }
  }
);
</script>
