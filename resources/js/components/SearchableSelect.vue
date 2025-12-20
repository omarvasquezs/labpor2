<template>
  <div class="position-relative" ref="container">
    <div class="form-select bg-white py-2 d-flex justify-content-between align-items-center cursor-pointer" 
         @click="toggleDropdown"
         :class="{ 'show': isOpen }">
      <span v-if="selectedLabel">{{ selectedLabel }}</span>
      <span v-else class="text-secondary">{{ placeholder }}</span>
      <i class="bi bi-chevron-down small"></i>
    </div>

    <div v-if="isOpen" class="position-absolute w-100 bg-white border border-top-0 rounded-bottom shadow-sm z-3" style="top: 100%;">
      <div class="p-2 border-bottom">
        <input type="text" 
               class="form-control form-control-sm border-0 bg-light" 
               placeholder="Teclee para buscar..." 
               v-model="searchQuery"
               @click.stop
               ref="searchInput">
      </div>
      <ul class="list-unstyled mb-0 max-h-200 overflow-auto custom-scrollbar">
        <li v-for="option in filteredOptions" 
            :key="option.value" 
            class="px-3 py-2 cursor-pointer hover-bg-light"
            @click="selectOption(option)">
            {{ option.label }}
        </li>
        <li v-if="filteredOptions.length === 0" class="px-3 py-2 text-secondary small text-center">
            No se encontraron resultados
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  modelValue: [String, Number],
  options: {
    type: Array,
    default: () => []
  },
  placeholder: {
    type: String,
    default: 'Seleccione una opción'
  }
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const searchQuery = ref('');
const container = ref(null);
const searchInput = ref(null);

const selectedLabel = computed(() => {
  const option = props.options.find(o => o.value === props.modelValue);
  return option ? option.label : '';
});

const filteredOptions = computed(() => {
  if (!searchQuery.value) return props.options;
  const query = searchQuery.value.toLowerCase();
  return props.options.filter(option => 
    option.label.toLowerCase().includes(query)
  );
});

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        setTimeout(() => searchInput.value?.focus(), 100);
    }
};

const selectOption = (option) => {
    emit('update:modelValue', option.value);
    isOpen.value = false;
    searchQuery.value = '';
};

const handleClickOutside = (event) => {
    if (container.value && !container.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
.hover-bg-light:hover {
    background-color: #f8f9fa;
    color: #000;
}
.max-h-200 {
    max-height: 200px;
}
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 3px;
}
</style>
