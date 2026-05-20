<template>
  <div class="wh-node">
    <div 
      class="wh-node-content" 
      :class="{ active: isActive }"
      @click="$emit('select', node)"
    >
      <div class="flex items-center gap-1 flex-1">
        <button 
          v-if="node.children && node.children.length" 
          @click.stop="expanded = !expanded" 
          class="wh-node-arr"
        >
          {{ expanded ? '▾' : '▸' }}
        </button>
        <span v-else class="w-4"></span>
        <span class="wh-node-name">{{ node.name }}</span>
      </div>
      
      <div class="wh-node-actions" @click.stop>
        <button @click="$emit('add', node)" class="text-blue-500 hover:text-blue-700" title="Thêm thư mục con">+</button>
        <button @click="$emit('edit', node)" class="text-amber-500 hover:text-amber-700" title="Sửa">✎</button>
        <button @click="$emit('delete', node)" class="text-red-500 hover:text-red-700" title="Xóa">✕</button>
      </div>
    </div>
    
    <div v-if="expanded && node.children && node.children.length" class="wh-node-children">
      <WarehouseLocationNode 
        v-for="child in node.children" 
        :key="child.id" 
        :node="child"
        :active-id="activeId"
        @select="$emit('select', $event)"
        @add="$emit('add', $event)"
        @edit="$emit('edit', $event)"
        @delete="$emit('delete', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  node: Object,
  activeId: [Number, String]
});

const emit = defineEmits(['select', 'add', 'edit', 'delete']);

const expanded = ref(false);

const isActive = computed(() => {
  return props.activeId === props.node.id;
});
</script>

<style scoped>
.wh-node {
  margin-top: 2px;
}
.wh-node-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 6px 8px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.15s;
  font-size: 13px;
  color: #334155;
}
.wh-node-content:hover {
  background: #f1f5f9;
}
.wh-node-content.active {
  background: #e0e7ff;
  color: #3730a3;
  font-weight: bold;
}
.wh-node-arr {
  width: 16px;
  height: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  color: #94a3b8;
  cursor: pointer;
}
.wh-node-name {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.wh-node-actions {
  display: none;
  gap: 8px;
  font-size: 12px;
}
.wh-node-content:hover .wh-node-actions {
  display: flex;
}
.wh-node-children {
  padding-left: 16px;
  border-left: 1px solid #e2e8f0;
  margin-left: 7px;
}
</style>
