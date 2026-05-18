<template>
  <div class="sv-wrap">
    <div class="sv-label">{{ zoneName }}</div>
    <div class="sv-shelf-name">{{ shelfName }}</div>
    <div v-if="hasComps" class="sv-comps">
      <div v-for="n in 5" :key="n" class="sv-comp" :class="{ active: n === compartment }">
        <span class="sv-n">{{ n }}</span>
      </div>
    </div>
    <div v-else class="sv-floor">🔻 Dưới đất</div>
  </div>
</template>

<script>
import { LOCATION_TREE, getZoneName, getShelfName } from '@/utils/warehouseData.js';
export default {
  props: { location: Object },
  computed: {
    zoneName() { return getZoneName(this.location?.zone || ''); },
    shelfName() { return getShelfName(this.location?.shelf || ''); },
    compartment() { return this.location?.compartment || 0; },
    hasComps() {
      if (!this.location) return false;
      const zone = LOCATION_TREE.find(z => z.id === this.location.zone);
      if (!zone) return false;
      const shelf = zone.shelves.find(s => s.id === this.location.shelf);
      return shelf ? shelf.hasCompartments : false;
    }
  }
};
</script>

<style scoped>
.sv-wrap { background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px; min-width:130px; text-align:center; }
.sv-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; }
.sv-shelf-name { font-size:12px; font-weight:800; color:#1e293b; margin:2px 0 6px; }
.sv-comps { display:flex; gap:4px; justify-content:center; }
.sv-comp { width:22px; height:28px; border-radius:4px; background:#e2e8f0; display:flex; align-items:center; justify-content:center; transition:.2s; }
.sv-comp.active { background:linear-gradient(135deg,#3b82f6,#6366f1); box-shadow:0 2px 8px rgba(99,102,241,.4); }
.sv-n { font-size:10px; font-weight:800; color:#94a3b8; }
.sv-comp.active .sv-n { color:#fff; }
.sv-floor { font-size:12px; color:#94a3b8; padding:4px; }
</style>
