<template>
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-bold text-xl text-gray-800">Kho Hàng</h2>
        <input v-model="searchQuery" type="text" placeholder=" Tìm sản phẩm theo tên..." class="wh-search" />
      </div>
    </template>
    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="wh-wrap">
          <!-- SIDEBAR -->
          <aside class="wh-sidebar">
            <div class="wh-sidebar-hd">
              <span @click="clearFilter" class="wh-title-clickable" title="Xem tất cả sản phẩm"> Vị Trí Kho</span>
              <button @click="clearFilter" class="wh-clr">✕ Xóa lọc</button>
            </div>
            <div class="wh-tree">
              <div v-for="zone in locationTree" :key="zone.id" class="wh-zone-item">
                <button class="wh-zone-btn" :class="{active:activeFilter.zone===zone.id&&!activeFilter.shelf}" @click="clickZone(zone)">
                  <span>{{ zone.icon }} {{ zone.name }}</span>
                  <span class="wh-arr">{{ expandedZones.includes(zone.id) ? '▾' : '▸' }}</span>
                </button>
                <div v-show="expandedZones.includes(zone.id)" class="wh-shelves">
                  <div v-for="shelf in zone.shelves" :key="shelf.id" class="wh-shelf-item">
                    <button class="wh-shelf-btn" :class="{active:activeFilter.zone===zone.id&&activeFilter.shelf===shelf.id&&!activeFilter.compartment}" @click="clickShelf(zone,shelf)">
                      <span>{{ shelf.name }}</span>
                      <span v-if="shelf.hasCompartments" class="wh-arr text-xs">{{ expandedShelves.includes(zone.id+shelf.id)?'▾':'▸' }}</span>
                    </button>
                    <div v-if="shelf.hasCompartments && expandedShelves.includes(zone.id+shelf.id)" class="wh-comps">
                      <button v-for="n in 5" :key="n" class="wh-comp" :class="{active:activeFilter.zone===zone.id&&activeFilter.shelf===shelf.id&&activeFilter.compartment===n}" @click="activeFilter={zone:zone.id,shelf:shelf.id,compartment:n}">Ngăn {{ n }}</button>
                    </div>
                  </div>
                  <p v-if="!zone.shelves.length" class="wh-area-lbl">Khu vực chung</p>
                </div>
              </div>
            </div>
          </aside>
          <!-- MAIN -->
          <main class="wh-main">
            <div class="wh-main-hd">
              <span class="text-sm font-bold text-slate-500">{{ filteredProducts.length }} sản phẩm</span>
              <button @click="openAddModal" class="wh-add-btn">+ Thêm sản phẩm</button>
            </div>
            <div v-if="!filteredProducts.length" class="wh-empty">
              <div class="text-5xl mb-3"></div>
              <p class="text-slate-400 font-semibold">Không có sản phẩm nào phù hợp</p>
            </div>
            <div v-for="p in paginatedProducts" :key="p.id" class="wh-row">
              <!-- GIỮA: Tên + địa chỉ + Hình ảnh vị trí nằm sát bên -->
              <div class="wh-row-info">
                
                <!-- TRÁI: Hình ảnh sản phẩm (Nằm sát bên trái kế bên tên) -->
                <div class="wh-info-prodimages">
                  <template v-if="p.images && p.images.length">
                    <div v-for="(img, idx) in p.images" :key="img" class="wh-row-prodimg-left cursor-pointer" :class="{'wh-img-small': p.images.length > 2}" @click="openImgViewer(p, idx)">
                      <img :src="img" class="wh-prodimg-left-img" />
                      <span class="wh-img-order">{{ idx + 1 }}</span>
                    </div>
                  </template>
                  <div v-else class="wh-row-prodimg-left">
                    <div class="wh-no-prodimg-left"><span>📦</span><p>Hình sản phẩm</p></div>
                  </div>
                </div>

                <!-- GIỮA: Phần chữ: Tên + địa chỉ -->
                <div class="wh-info-text">
                  <div class="wh-row-name">{{ p.name }}</div>
                  <div class="wh-row-locs">
                    <p v-if="!p.locations||!p.locations.length" class="wh-no-loc">Chưa có vị trí</p>
                    <div v-for="(loc,i) in p.locations" :key="loc.id" class="wh-loc-item">
                      <span class="wh-loc-num">{{ i+1 }}</span>
                      <span class="wh-tag-zone">{{ getZoneName(loc.zone) }}</span>
                      <span class="wh-sep">›</span>
                      <span class="wh-tag-shelf">{{ getShelfName(loc.shelf) }}</span>
                      <template v-if="loc.compartment>0">
                        <span class="wh-sep">›</span>
                        <span class="wh-tag-comp">Ngăn {{ loc.compartment }}</span>
                      </template>
                    </div>
                  </div>
                </div>

                <!-- PHẢI: Hình ảnh vị trí (Kích thước bằng với hình ảnh sản phẩm) -->
                <div class="wh-info-locimages">
                  <template v-if="p.location_images && p.location_images.length">
                    <div v-for="(img, idx) in p.location_images" :key="img" class="wh-row-locimg-right cursor-pointer" :class="{'wh-img-small': p.location_images.length > 2}" @click="openLocImgViewer(p, idx)">
                      <img :src="img" class="wh-locimg-right-img" />
                      <span class="wh-img-order">{{ idx + 1 }}</span>
                    </div>
                  </template>
                  <div v-else class="wh-row-locimg-right">
                    <div class="wh-no-locimg-right"><span>📍</span><p>Hình vị trí</p></div>
                  </div>
                </div>
              </div>

              <!-- PHẢI: Nút sửa/xóa nằm sát bên phải, xếp trên dưới nhau -->
              <div class="wh-row-actions-right">
                <button class="wh-btn-e" @click="openEditModal(p)" title="Sửa">Sửa</button>
                <button class="wh-btn-d" @click="doDelete(p)" title="Xóa">Xóa</button>
              </div>
            </div>
            <div v-if="filteredProducts.length>pageLimit" class="flex gap-3 justify-center py-4">
              <button v-if="pageLimit<filteredProducts.length" @click="pageLimit+=10" class="wh-pg-btn bg-blue-50 text-blue-600">⬇ Xem thêm</button>
              <button v-if="pageLimit>10" @click="pageLimit=10" class="wh-pg-btn bg-slate-100 text-slate-600">⬆ Thu gọn</button>
            </div>
          </main>
        </div>
      </div>
    </div>
    <!-- Modal Thêm/Sửa -->
    <Modal :show="showModal" @close="closeModal">
      <div class="p-6 bg-white">
        <h2 class="text-xl font-black mb-5 text-slate-800">{{ editingProduct?'Sửa sản phẩm':'Thêm sản phẩm mới' }}</h2>
        <div class="space-y-5">
          <div>
            <label class="wh-lbl">Tên sản phẩm</label>
            <input v-model="form.name" type="text" class="wh-input w-full" placeholder="Nhập tên sản phẩm" />
          </div>
          <div>
            <div class="flex justify-between items-center mb-2">
              <label class="wh-lbl">Vị trí lưu trữ</label>
              <button @click="addLoc" class="text-sm font-bold text-blue-600 hover:text-blue-800">+ Thêm vị trí</button>
            </div>
            <div v-for="(loc,idx) in form.locations" :key="idx" class="flex gap-2 mb-2 items-center flex-wrap">
              <select v-model="loc.zone" @change="onZoneChg(loc)" class="wh-input flex-1 min-w-[120px]">
                <option v-for="z in locationTree" :key="z.id" :value="z.id">{{ z.icon }} {{ z.name }}</option>
              </select>
              <select v-model="loc.shelf" @change="loc.compartment=1" class="wh-input flex-1 min-w-[110px]" :disabled="!getZoneShelves(loc.zone).length">
                <option v-if="!getZoneShelves(loc.zone).length" value="">Khu vực chung</option>
                <option v-for="s in getZoneShelves(loc.zone)" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
              <select v-if="shelfHasComps(loc.zone,loc.shelf)" v-model.number="loc.compartment" class="wh-input w-28">
                <option v-for="n in 5" :key="n" :value="n">Ngăn {{ n }}</option>
              </select>
              <button @click="form.locations.splice(idx,1)" class="text-red-500 hover:text-red-700 font-bold text-xl leading-none">✕</button>
            </div>
            <div v-if="!form.locations.length" class="text-center text-sm text-slate-400 py-3 border-2 border-dashed border-slate-200 rounded-lg">Chưa có vị trí. Nhấn "+ Thêm vị trí"</div>
          </div>
          <!-- Hai phần ảnh: sản phẩm + vị trí -->
          <div class="grid grid-cols-2 gap-4">
            <!-- Hình ảnh sản phẩm -->
            <div class="wh-img-section">
              <label class="wh-lbl">Hình ảnh sản phẩm</label>
              <label class="wh-img-upload-btn">
                 Chọn ảnh<input type="file" multiple accept="image/*" class="hidden" @change="onFileChg" />
              </label>
              <div class="flex flex-wrap gap-2 mt-2">
                <div v-for="(img,i) in form.existingImages" :key="'e'+i" class="relative w-16 h-16 rounded-lg overflow-hidden border border-slate-200 group">
                  <img :src="img" class="w-full h-full object-cover" />
                  <button @click.prevent="form.existingImages.splice(i,1)" class="abs-del">✕</button>
                  <div class="abs-lbl bg-black/50">Lưu</div>
                </div>
                <div v-for="(img,i) in newPreviews" :key="'n'+i" class="relative w-16 h-16 rounded-lg overflow-hidden border border-blue-300 group">
                  <img :src="img" class="w-full h-full object-cover" />
                  <button @click.prevent="rmNewImg(i)" class="abs-del">✕</button>
                  <div class="abs-lbl bg-blue-600/80">Mới</div>
                </div>
                <div v-if="!form.existingImages.length&&!newPreviews.length" class="w-full text-center py-3 border-2 border-dashed border-slate-200 rounded-lg text-slate-400 text-xs">Chưa có ảnh</div>
              </div>
            </div>
            <!-- Hình ảnh vị trí -->
            <div class="wh-img-section">
              <label class="wh-lbl">Hình ảnh vị trí</label>
              <label class="wh-img-upload-btn wh-img-upload-loc">
                Chọn ảnh<input type="file" multiple accept="image/*" class="hidden" @change="onLocImgChg" />
              </label>
              <div class="flex flex-wrap gap-2 mt-2">
                <div v-for="(img,i) in form.existingLocImgs" :key="'le'+i" class="relative w-16 h-16 rounded-lg overflow-hidden border border-slate-200 group">
                  <img :src="img" class="w-full h-full object-cover" />
                  <button @click.prevent="form.existingLocImgs.splice(i,1)" class="abs-del">✕</button>
                  <div class="abs-lbl bg-black/50">Lưu</div>
                </div>
                <div v-for="(img,i) in locImgPreviews" :key="'ln'+i" class="relative w-16 h-16 rounded-lg overflow-hidden border border-amber-300 group">
                  <img :src="img" class="w-full h-full object-cover" />
                  <button @click.prevent="rmLocImg(i)" class="abs-del">✕</button>
                  <div class="abs-lbl bg-amber-600/80">Mới</div>
                </div>
                <div v-if="!form.existingLocImgs.length&&!locImgPreviews.length" class="w-full text-center py-3 border-2 border-dashed border-slate-200 rounded-lg text-slate-400 text-xs">Chưa có ảnh vị trí</div>
              </div>
            </div>
          </div>
        </div>
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
          <button @click="closeModal" class="wh-btn-cancel">Hủy</button>
          <button @click="saveProduct" class="wh-btn-save" :disabled="saving">{{ saving?'Đang lưu...':'Lưu sản phẩm' }}</button>
        </div>
      </div>
    </Modal>
    <!-- Image Viewer -->
    <Modal :show="showViewer" @close="closeViewer" maxWidth="2xl">
      <div class="p-4 bg-gray-900 rounded-lg relative">
        <button @click="closeViewer" class="absolute top-3 right-3 text-white bg-black/50 w-8 h-8 rounded-full flex items-center justify-center z-10">✕</button>
        <div class="flex items-center justify-center min-h-[300px] max-h-[70vh]">
          <img v-if="viewImg" :src="viewImg" class="max-w-full max-h-[65vh] object-contain" />
        </div>
        <div v-if="viewProd && viewerImages && viewerImages.length>1" class="flex gap-2 mt-3 overflow-x-auto pb-1">
          <img v-for="img in viewerImages" :key="img" :src="img" @click="viewImg=img" class="w-14 h-14 object-cover cursor-pointer rounded border-2 transition flex-shrink-0" :class="viewImg===img?(viewType==='location'?'border-amber-400':'border-blue-400'):'border-transparent opacity-50 hover:opacity-100'" />
        </div>
      </div>
    </Modal>

    <!-- Custom Delete Confirmation Modal -->
    <Modal :show="confirmDeleteModal" @close="closeDeleteModal" maxWidth="md">
      <div class="p-6 text-center bg-white rounded-xl">
        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">Xác nhận xóa sản phẩm</h3>
        <p class="text-sm text-slate-500 mb-6 px-2 leading-relaxed">
          Bạn có chắc chắn muốn xóa sản phẩm <strong class="text-slate-800 font-extrabold">"{{ productToDelete?.name }}"</strong>? Hành động này sẽ xóa vĩnh viễn sản phẩm khỏi kho hàng.
        </p>
        <div class="flex gap-3 justify-center">
          <button @click="closeDeleteModal" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 font-bold transition duration-200 text-sm">
            Hủy bỏ
          </button>
          <button @click="confirmDelete" :disabled="deleting" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold transition duration-200 text-sm flex items-center gap-2 shadow-lg shadow-rose-600/20">
            <span v-if="deleting" class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span>
            {{ deleting ? 'Đang xóa...' : 'Xóa sản phẩm' }}
          </button>
        </div>
      </div>
    </Modal>
  </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { LOCATION_TREE, getZoneName, getShelfName } from '@/utils/warehouseData.js';
import axios from 'axios';
export default {
  components: { AuthenticatedLayout, Modal },
  data() {
    return {
      locationTree: LOCATION_TREE,
      products: [],
      searchQuery: '',
      expandedZones: LOCATION_TREE.map(z => z.id),
      expandedShelves: [],
      activeFilter: { zone: null, shelf: null, compartment: null },
      showModal: false, editingProduct: null, saving: false,
      form: { name: '', locations: [], existingImages: [], existingLocImgs: [] },
      newImages: [], newPreviews: [],
      newLocImgs: [], locImgPreviews: [],
      showViewer: false, viewProd: null, viewImg: null, viewType: 'product',
      pageLimit: 10,
      confirmDeleteModal: false,
      productToDelete: null,
      deleting: false,
    };
  },
  mounted() { this.loadProducts(); },
  computed: {
    filteredProducts() {
      let list = this.products;
      const { zone, shelf, compartment } = this.activeFilter;
      if (zone) {
        list = list.filter(p => p.locations && p.locations.some(l => {
          if (!shelf) return l.zone === zone;
          if (!compartment) return l.zone === zone && l.shelf === shelf;
          return l.zone === zone && l.shelf === shelf && l.compartment === compartment;
        }));
      }
      if (this.searchQuery.trim()) {
        const q = this.searchQuery.toLowerCase();
        list = list.filter(p => p.name.toLowerCase().includes(q));
      }
      return list;
    },
    paginatedProducts() { return this.filteredProducts.slice(0, this.pageLimit); },
    viewerImages() {
      if (!this.viewProd) return [];
      return this.viewType === 'location' ? this.viewProd.location_images : this.viewProd.images;
    }
  },
  methods: {
    getZoneName, getShelfName,
    async loadProducts() {
      try { const r = await axios.get('/warehouse/products'); this.products = r.data; } catch(e) { console.error(e); }
    },
    clickZone(zone) {
      const id = zone.id;
      if (this.activeFilter.zone === id && !this.activeFilter.shelf) {
        const i = this.expandedZones.indexOf(id);
        i === -1 ? this.expandedZones.push(id) : this.expandedZones.splice(i, 1);
      } else {
        this.activeFilter = { zone: id, shelf: null, compartment: null };
        if (!this.expandedZones.includes(id)) this.expandedZones.push(id);
      }
    },
    clickShelf(zone, shelf) {
      const key = zone.id + shelf.id;
      if (this.activeFilter.zone === zone.id && this.activeFilter.shelf === shelf.id && !this.activeFilter.compartment) {
        if (shelf.hasCompartments) {
          const i = this.expandedShelves.indexOf(key);
          i === -1 ? this.expandedShelves.push(key) : this.expandedShelves.splice(i, 1);
        }
      } else {
        this.activeFilter = { zone: zone.id, shelf: shelf.id, compartment: null };
        if (!this.expandedZones.includes(zone.id)) this.expandedZones.push(zone.id);
        if (shelf.hasCompartments && !this.expandedShelves.includes(key)) this.expandedShelves.push(key);
      }
    },
    clearFilter() {
      this.activeFilter = { zone: null, shelf: null, compartment: null };
      this.searchQuery = '';
    },
    getZoneShelves(zoneId) { const z = LOCATION_TREE.find(z => z.id === zoneId); return z ? z.shelves : []; },
    shelfHasComps(zoneId, shelfId) {
      const z = LOCATION_TREE.find(z => z.id === zoneId); if (!z) return false;
      const s = z.shelves.find(s => s.id === shelfId); return s ? s.hasCompartments : false;
    },
    onZoneChg(loc) { const sh = this.getZoneShelves(loc.zone); loc.shelf = sh.length ? sh[0].id : ''; loc.compartment = 1; },
    addLoc() { this.form.locations.push({ zone: 'T1', shelf: 'LEFT', compartment: 1 }); },
    openAddModal() {
      this.editingProduct = null;
      this.form = { name: '', locations: [{ zone: 'T1', shelf: 'LEFT', compartment: 1 }], existingImages: [], existingLocImgs: [] };
      this.newImages = []; this.newPreviews = [];
      this.newLocImgs = []; this.locImgPreviews = [];
      this.showModal = true;
    },
    openEditModal(p) {
      this.editingProduct = p;
      this.form = {
        name: p.name,
        locations: (p.locations || []).map(l => ({ zone: l.zone, shelf: l.shelf, compartment: l.compartment })),
        existingImages: p.images ? [...p.images] : [],
        existingLocImgs: p.location_images ? [...p.location_images] : [],
      };
      this.newImages = []; this.newPreviews = [];
      this.newLocImgs = []; this.locImgPreviews = [];
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false; this.editingProduct = null;
      this.newPreviews.forEach(u => URL.revokeObjectURL(u));
      this.locImgPreviews.forEach(u => URL.revokeObjectURL(u));
      this.newImages = []; this.newPreviews = [];
      this.newLocImgs = []; this.locImgPreviews = [];
    },
    async saveProduct() {
      if (!this.form.name.trim()) { alert('Vui lòng nhập tên sản phẩm'); return; }
      this.saving = true;
      try {
        const fd = new FormData();
        fd.append('name', this.form.name);
        fd.append('locations', JSON.stringify(this.form.locations));
        this.form.existingImages.forEach(img => fd.append('existing_images[]', img));
        this.newImages.forEach(f => fd.append('new_images[]', f));
        this.form.existingLocImgs.forEach(img => fd.append('existing_location_images[]', img));
        this.newLocImgs.forEach(f => fd.append('new_location_images[]', f));
        if (this.editingProduct) {
          fd.append('_method', 'PUT');
          await axios.post(`/warehouse/products/${this.editingProduct.id}`, fd, { headers: { 'Content-Type': 'multipart/form-data' } });
        } else {
          await axios.post('/warehouse/products', fd, { headers: { 'Content-Type': 'multipart/form-data' } });
        }
        await this.loadProducts(); this.closeModal();
      } catch(e) { console.error(e); alert('Lỗi khi lưu. Vui lòng thử lại.'); }
      this.saving = false;
    },
    doDelete(p) {
      this.productToDelete = p;
      this.confirmDeleteModal = true;
    },
    closeDeleteModal() {
      this.confirmDeleteModal = false;
      this.productToDelete = null;
    },
    async confirmDelete() {
      if (!this.productToDelete) return;
      this.deleting = true;
      try {
        await axios.delete(`/warehouse/products/${this.productToDelete.id}`);
        await this.loadProducts();
        this.closeDeleteModal();
      } catch(e) {
        console.error(e);
        const errMsg = e.response?.data?.message || e.response?.data?.error || e.message;
        alert('Lỗi khi xóa sản phẩm: ' + errMsg);
      } finally {
        this.deleting = false;
      }
    },
    onFileChg(e) {
      Array.from(e.target.files).forEach(f => { this.newImages.push(f); this.newPreviews.push(URL.createObjectURL(f)); });
      e.target.value = null;
    },
    rmNewImg(idx) { URL.revokeObjectURL(this.newPreviews[idx]); this.newImages.splice(idx,1); this.newPreviews.splice(idx,1); },
    onLocImgChg(e) {
      Array.from(e.target.files).forEach(f => {
        this.newLocImgs.push(f);
        this.locImgPreviews.push(URL.createObjectURL(f));
      });
      e.target.value = null;
    },
    rmLocImg(idx) {
      URL.revokeObjectURL(this.locImgPreviews[idx]);
      this.newLocImgs.splice(idx, 1);
      this.locImgPreviews.splice(idx, 1);
    },
    openImgViewer(p) { if (!p.images||!p.images.length) return; this.viewProd=p; this.viewImg=p.images[0]; this.viewType='product'; this.showViewer=true; },
    openLocImgViewer(p) { if (!p.location_images||!p.location_images.length) return; this.viewProd=p; this.viewImg=p.location_images[0]; this.viewType='location'; this.showViewer=true; },
    closeViewer() { this.showViewer=false; this.viewProd=null; this.viewImg=null; this.viewType='product'; },
  }
};
</script>

<style scoped>
.wh-search { width:300px; padding:8px 16px; border:1px solid #e2e8f0; border-radius:20px; font-size:14px; background:#f8fafc; outline:none; transition:.2s; }
.wh-search:focus { background:#fff; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
.wh-wrap { display:flex; gap:24px; min-height:700px; font-family:'Inter',system-ui,sans-serif; }
/* SIDEBAR */
.wh-sidebar { width:268px; min-width:268px; background:#fff; border-radius:16px; border:1px solid #e2e8f0; box-shadow:0 4px 24px rgba(0,0,0,.05); align-self:flex-start; position:sticky; top:80px; overflow:hidden; }
.wh-sidebar-hd { padding:16px 18px; font-weight:800; font-size:13px; color:#0f172a; background:linear-gradient(135deg,#f8fafc,#f1f5f9); border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; text-transform:uppercase; letter-spacing:.5px; }
.wh-title-clickable { cursor:pointer; transition:.15s; }
.wh-title-clickable:hover { color:#3b82f6; }
.wh-clr { font-size:11px; color:#94a3b8; background:none; border:none; cursor:pointer; font-weight:600; }
.wh-clr:hover { color:#ef4444; }
.wh-tree { max-height:calc(100vh - 210px); overflow-y:auto; padding:8px; }
.wh-zone-btn { width:100%; display:flex; justify-content:space-between; align-items:center; padding:9px 12px; border-radius:9px; font-size:13px; font-weight:700; color:#334155; background:none; border:none; cursor:pointer; transition:.15s; text-align:left; }
.wh-zone-btn:hover, .wh-zone-btn.active { background:linear-gradient(135deg,#eff6ff,#e0e7ff); color:#3730a3; }
.wh-arr { font-size:10px; color:#94a3b8; }
.wh-shelves { padding-left:14px; margin-bottom:4px; }
.wh-shelf-btn { width:100%; display:flex; justify-content:space-between; align-items:center; padding:6px 10px; border-radius:7px; font-size:12px; font-weight:600; color:#64748b; background:none; border:none; cursor:pointer; transition:.15s; text-align:left; }
.wh-shelf-btn:hover, .wh-shelf-btn.active { background:#f0fdf4; color:#166534; }
.wh-comps { display:flex; flex-wrap:wrap; gap:4px; padding:5px 8px 8px; }
.wh-comp { padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; background:#f1f5f9; color:#475569; border:none; cursor:pointer; transition:.15s; }
.wh-comp:hover, .wh-comp.active { background:linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; box-shadow:0 2px 8px rgba(99,102,241,.3); }
.wh-area-lbl { font-size:11px; color:#94a3b8; padding:5px 10px; font-style:italic; }
/* MAIN */
.wh-main { flex:1; min-width:0; display:flex; flex-direction:column; gap:10px; }
.wh-main-hd { display:flex; justify-content:space-between; align-items:center; padding:14px 20px; background:#fff; border-radius:13px; border:1px solid #e2e8f0; }
.wh-add-btn { padding:9px 20px; background:linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; border:none; border-radius:10px; font-size:13px; font-weight:800; cursor:pointer; transition:.2s; box-shadow:0 4px 12px rgba(99,102,241,.25); }
.wh-add-btn:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(99,102,241,.35); }
.wh-empty { text-align:center; padding:60px 20px; background:#fff; border-radius:16px; border:2px dashed #e2e8f0; color:#94a3b8; }
/* ROW CARD - 3 cột: ảnh sản phẩm | thông tin | ảnh vị trí */
.wh-row { background:#fff; border:1px solid #e2e8f0; border-radius:14px; display:flex; align-items:stretch; overflow:hidden; transition:.2s; box-shadow:0 2px 8px rgba(0,0,0,.03); }
.wh-row:hover { box-shadow:0 8px 28px rgba(0,0,0,.09); border-color:#c7d2fe; transform:translateY(-2px); }

/* CỘT GIỮA: Thông tin + Hình ảnh vị trí nằm sát bên */
.wh-row-info { flex: 1; padding: 14px 18px; display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 20px; min-width: 0; border-right: 1px solid #f1f5f9; }

/* Container for product images on the left of text */
.wh-info-prodimages {
  display: flex;
  gap: 8px;
  flex-wrap: nowrap;
  align-items: center;
  flex-shrink: 1;
  min-width: 0;
}

/* Product image item styling */
.wh-row-prodimg-left {
  width: 140px;
  height: 110px;
  border-radius: 10px;
  border: 1px solid #e2e8f0;
  position: relative;
  overflow: hidden;
  background: #f8fafc;
  cursor: pointer;
  flex-shrink: 1;
  flex-grow: 0;
  min-width: 80px;
  display: block;
  padding: 0;
  transition: width .2s, height .2s, border-radius .2s;
}
.wh-row-prodimg-left.wh-img-small {
  width: 70px;
  height: 60px;
  min-width: 50px;
  border-radius: 6px;
}
.wh-img-order {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(15, 23, 42, 0.7);
  color: #fff;
  font-size: 10px;
  font-weight: 800;
  text-align: center;
  padding: 2px 0;
  line-height: 1;
  transition: font-size .2s, padding .2s;
  pointer-events: none;
}
.wh-img-small .wh-img-order {
  font-size: 8px;
  padding: 1px 0;
}
.wh-prodimg-left-img { width: 100%; height: 100%; object-fit: cover; transition: .4s; }
.wh-row-prodimg-left:hover .wh-prodimg-left-img { transform: scale(1.06); }
.wh-no-prodimg-left { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; color: #94a3b8; }
.wh-no-prodimg-left span { font-size: 26px; }
.wh-no-prodimg-left p { font-size: 10px; font-weight: 600; color: #94a3b8; text-align: center; }

.wh-info-text { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 10px; }
.wh-row-name { font-size:15px; font-weight:800; color:#0f172a; line-height:1.35; }
.wh-row-locs { display:flex; flex-direction:column; gap:6px; }
.wh-no-loc { font-size:12px; color:#94a3b8; font-style:italic; }
.wh-loc-item { display:flex; align-items:center; gap:5px; flex-wrap:wrap; }
.wh-loc-num { width:18px; height:18px; background:linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; border-radius:50%; font-size:9px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.wh-tag-zone { font-size:11px; font-weight:700; color:#1e40af; background:#dbeafe; padding:2px 8px; border-radius:6px; }
.wh-tag-shelf { font-size:11px; font-weight:700; color:#065f46; background:#d1fae5; padding:2px 8px; border-radius:6px; }
.wh-tag-comp { font-size:11px; font-weight:700; color:#6d28d9; background:#ede9fe; padding:2px 8px; border-radius:6px; }
.wh-sep { font-size:11px; color:#cbd5e1; font-weight:bold; }

/* Container for location images */
.wh-info-locimages {
  display: flex;
  gap: 8px;
  flex-wrap: nowrap;
  align-items: center;
  flex-shrink: 1;
  min-width: 0;
}

/* Location image item styling (matching size of product image) */
.wh-row-locimg-right {
  width: 140px;
  height: 110px;
  border-radius: 10px;
  overflow: hidden;
  border: 1px solid #e2e8f0;
  position: relative;
  background: #fffbeb;
  flex-shrink: 1;
  flex-grow: 0;
  min-width: 80px;
  transition: width .2s, height .2s, border-radius .2s;
}
.wh-row-locimg-right.wh-img-small {
  width: 70px;
  height: 60px;
  min-width: 50px;
  border-radius: 6px;
}
.wh-row-locimg-right img { width: 100%; height: 100%; object-fit: cover; transition: .4s; }
.wh-row-locimg-right:hover img { transform: scale(1.06); }
.wh-no-locimg-right { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; }
.wh-no-locimg-right span { font-size: 26px; }
.wh-no-locimg-right p { font-size: 9px; font-weight: 600; color: #d97706; text-align: center; }

/* CỘT PHẢI: Nút sửa/xóa xếp trên dưới nhau */
.wh-row-actions-right { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; padding: 12px 16px; min-width: 64px; }
.wh-btn-e, .wh-btn-d { width:32px; height:32px; border-radius:8px; border:none; cursor:pointer; font-size:14px; display:flex; align-items:center; justify-content:center; transition:.15s; }
.wh-btn-e { background:#eff6ff; } .wh-btn-e:hover { background:#dbeafe; }
.wh-btn-d { background:#fef2f2; } .wh-btn-d:hover { background:#fee2e2; }
.wh-pg-btn { padding:8px 20px; border:none; border-radius:999px; font-size:13px; font-weight:700; cursor:pointer; transition:.15s; }
.wh-pg-btn:hover { filter:brightness(.95); }
/* MODAL */
.wh-lbl { display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.4px; }
.wh-input { padding:9px 13px; border:1px solid #cbd5e1; border-radius:9px; font-size:13px; outline:none; transition:.2s; background:#fff; }
.wh-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
.wh-btn-cancel { padding:9px 22px; background:#fff; border:1px solid #cbd5e1; border-radius:9px; font-size:13px; font-weight:700; cursor:pointer; color:#64748b; transition:.15s; }
.wh-btn-cancel:hover { background:#f8fafc; }
.wh-btn-save { padding:9px 26px; background:linear-gradient(135deg,#10b981,#059669); color:#fff; border:none; border-radius:9px; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 4px 12px rgba(16,185,129,.2); transition:.2s; }
.wh-btn-save:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(16,185,129,.3); }
.wh-btn-save:disabled { opacity:.6; cursor:not-allowed; transform:none; }
.abs-del { position:absolute; top:3px; right:3px; background:rgba(239,68,68,.9); color:#fff; border-radius:50%; width:18px; height:18px; font-size:10px; display:flex; align-items:center; justify-content:center; border:none; cursor:pointer; opacity:0; transition:.15s; font-weight:700; }
.group:hover .abs-del { opacity:1; }
.abs-lbl { position:absolute; bottom:0; inset-inline:0; color:#fff; font-size:9px; text-align:center; padding:2px 0; }
/* MODAL: Image sections */
.wh-img-section { display:flex; flex-direction:column; gap:6px; }
.wh-img-upload-btn { cursor:pointer; display:inline-flex; align-items:center; gap:6px; background:#eff6ff; border:1px solid #bfdbfe; color:#1d4ed8; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; transition:.15s; }
.wh-img-upload-btn:hover { background:#dbeafe; }
.wh-img-upload-loc { background:#fffbeb; border-color:#fcd34d; color:#92400e; }
.wh-img-upload-loc:hover { background:#fef3c7; }
</style>
