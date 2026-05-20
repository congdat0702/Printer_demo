<template>
  <div class="loc-node" :class="'depth-' + depth">
    <!-- Level 0: Tầng (Bold Header) -->
    <div v-if="depth === 0" class="loc-lvl0 group/hd" @click="toggleSelect(node.id)">
        <span class="font-black text-[15px] flex-1 transition-colors" :class="isSelected ? 'text-blue-600' : 'text-slate-800'">{{ node.name }}</span>
        <!-- Actions (Hover) -->
        <div class="opacity-0 group-hover/hd:opacity-100 flex gap-2 pr-2">
            <button @click.stop="$emit('add', node)" class="text-blue-500 hover:text-blue-700 text-[11px] font-bold" title="Thêm con">+</button>
            <button @click.stop="$emit('edit', node)" class="text-amber-500 hover:text-amber-700 text-[11px] font-bold" title="Sửa">✎</button>
            <button @click.stop="$emit('delete', node)" class="text-red-500 hover:text-red-700 text-[11px] font-bold" title="Xóa">✕</button>
        </div>
        <!-- Mũi tên (giả lập) -->
        <span class="text-xs" :class="isSelected ? 'text-blue-500' : 'text-slate-400'">▾</span>
    </div>

    <!-- Level 1: Kệ (Sub Header) -->
    <div v-else-if="depth === 1" class="loc-lvl1 group/hd mt-4 mb-2" @click="toggleSelect(node.id)">
        <span class="text-[13px] font-bold flex-1 transition-colors" :class="isSelected ? 'text-blue-600' : 'text-slate-500'">{{ node.name }}</span>
        <div class="opacity-0 group-hover/hd:opacity-100 flex gap-2 pr-2">
            <button @click.stop="$emit('add', node)" class="text-blue-500 hover:text-blue-700 text-[11px] font-bold">+</button>
            <button @click.stop="$emit('edit', node)" class="text-amber-500 hover:text-amber-700 text-[11px] font-bold">✎</button>
            <button @click.stop="$emit('delete', node)" class="text-red-500 hover:text-red-700 text-[11px] font-bold">✕</button>
        </div>
        <span class="text-slate-300 text-[10px]">▶</span>
    </div>

    <!-- Level 2+: Ngăn (Pills/Chips) -->
    <div v-else class="loc-pill-wrap group/pill inline-block relative mr-2 mb-2">
        <button 
           class="px-3 py-1.5 text-[12px] font-bold rounded-full transition-all border"
           :class="isSelected ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-500/30' : 'bg-[#f8fafc] text-slate-600 border-slate-200 hover:border-blue-300 hover:bg-blue-50'"
           @click.stop="toggleSelect(node.id)"
        >
           {{ node.name }}
        </button>
        <!-- Actions tooltip for pill -->
        <div class="opacity-0 group-hover/pill:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-white border border-slate-200 shadow-lg rounded flex items-center p-1 transition-opacity z-10 gap-1.5">
            <button @click.stop="$emit('add', node)" class="text-blue-500 hover:text-blue-700 text-[11px] font-black leading-none px-1">+</button>
            <button @click.stop="$emit('edit', node)" class="text-amber-500 hover:text-amber-700 text-[11px] font-black leading-none px-1">✎</button>
            <button @click.stop="$emit('delete', node)" class="text-red-500 hover:text-red-700 text-[11px] font-black leading-none px-1">✕</button>
        </div>
    </div>

    <!-- ================= RENDER CHILDREN ================= -->
    
    <div v-if="depth === 0" class="pl-4 pb-4 border-b border-slate-100 last:border-0">
       <template v-if="node.children && node.children.length">
           <WarehouseLocationGridNode 
              v-for="child in node.children" 
              :key="child.id" 
              :node="child" 
              :depth="depth + 1"
              :active-ids="activeIds"
              @select="$emit('select', $event)"
              @add="$emit('add', $event)"
              @edit="$emit('edit', $event)"
              @delete="$emit('delete', $event)"
           />
       </template>
       <div v-else class="italic text-[11px] text-slate-400 mt-1 mb-2 font-medium">Khu vực chung</div>
    </div>

    <div v-else-if="depth === 1" class="pl-4 flex flex-wrap">
       <template v-if="node.children && node.children.length">
           <WarehouseLocationGridNode 
              v-for="child in node.children" 
              :key="child.id" 
              :node="child" 
              :depth="depth + 1"
              :active-ids="activeIds"
              @select="$emit('select', $event)"
              @add="$emit('add', $event)"
              @edit="$emit('edit', $event)"
              @delete="$emit('delete', $event)"
           />
       </template>
    </div>

    <template v-else-if="depth >= 2 && node.children && node.children.length">
       <WarehouseLocationGridNode 
          v-for="child in node.children" 
          :key="child.id" 
          :node="child" 
          :depth="depth + 1"
          :active-ids="activeIds"
          @select="$emit('select', $event)"
          @add="$emit('add', $event)"
          @edit="$emit('edit', $event)"
          @delete="$emit('delete', $event)"
       />
    </template>
  </div>
</template>

<script>
export default {
  name: 'WarehouseLocationGridNode',
  props: {
    node: { type: Object, required: true },
    depth: { type: Number, default: 0 },
    activeIds: { type: Array, default: () => [] }
  },
  computed: {
    isSelected() {
      return this.activeIds.includes(this.node.id);
    }
  },
  methods: {
    toggleSelect(id) {
      this.$emit('select', id);
    }
  }
}
</script>

<style scoped>
.loc-lvl0 { display:flex; align-items:center; padding:12px 0 6px 0; cursor:pointer; }
.loc-lvl1 { display:flex; align-items:center; cursor:pointer; }
.loc-lvl0:hover .font-black { color: #3b82f6; }
.loc-lvl1:hover .font-bold { color: #3b82f6; }
</style>
