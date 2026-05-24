<template>
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-bold text-xl text-gray-800">Kho Hàng - {{ $page.props.auth.user.current_warehouse?.name || '' }}</h2>
        <input v-model="searchQuery" type="text" placeholder=" Tìm sản phẩm theo tên..." class="wh-search" />
      </div>
    </template>
    
    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Nếu chưa có kho nào được chọn -->
        <div v-if="!$page.props.auth.user.current_warehouse_id" class="text-center py-20 bg-white rounded-lg shadow">
            <h3 class="text-xl font-bold text-gray-700">Vui lòng chọn Kho Hàng từ menu góc phải bên trên.</h3>
        </div>
        
        <div v-else class="wh-wrap">
          <!-- SIDEBAR: DYNAMIC LOCATIONS -->
          <aside class="wh-sidebar">
            <div class="wh-sidebar-hd">
              <span @click="clearFilter" class="wh-title-clickable" title="Xem tất cả sản phẩm"> Vị Trí Kho</span>
              <div class="flex gap-2">
                <button @click="openLocationModal(null)" class="text-blue-600 hover:text-blue-800 font-bold" title="Thêm thư mục gốc">+</button>
                <button @click="clearFilter" class="wh-clr">✕ Bỏ lọc</button>
              </div>
            </div>
            <div class="wh-tree">
              <WarehouseLocationGridNode 
                v-for="node in locationTree" 
                :key="node.id" 
                :node="node"
                :active-ids="activeLocationId ? [activeLocationId] : []"
                @select="selectLocation"
                @add="openLocationModal"
                @edit="openEditLocationModal"
                @delete="confirmDeleteLocation"
              />
              <div v-if="!locationTree.length" class="text-center py-4 text-slate-400 text-sm">
                  Chưa có vị trí nào. Hãy nhấn dấu +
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
              <p class="text-slate-400 font-semibold">Không có sản phẩm nào phù hợp</p>
            </div>
            
            <div v-for="p in paginatedProducts" :key="p.id" class="wh-row">
              <!-- TRÁI: Hình ảnh sản phẩm -->
              <div class="wh-row-prodimg-left" @click="openImgViewer(p, 0)">
                <img v-if="p.images&&p.images.length" :src="p.images[0]" class="wh-prodimg-left-img" />
                <div v-else class="wh-no-prodimg-left"><span>📦</span><p>Hình sản phẩm</p></div>
                <div v-if="p.images&&p.images.length>1" class="wh-more-badge">+{{ p.images.length-1 }}</div>
              </div>

              <!-- GIỮA: Tên + địa chỉ + Hình ảnh vị trí nằm sát bên -->
              <div class="wh-row-info">
                <!-- Phần chữ: Tên + địa chỉ -->
                <div class="wh-info-text">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="wh-row-name">{{ p.name }}</span>
                    <!-- Nhãn phân loại sản phẩm -->
                    <span v-if="p.type === 'material'" class="px-2 py-0.5 text-[10px] font-bold rounded bg-sky-50 text-sky-700 border border-sky-200">Nguyên vật liệu</span>
                    <span v-else-if="p.type === 'semi_finished'" class="px-2 py-0.5 text-[10px] font-bold rounded bg-amber-50 text-amber-700 border border-amber-200">Bán thành phẩm</span>
                    <span v-else-if="p.type === 'finished'" class="px-2 py-0.5 text-[10px] font-bold rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Thành phẩm</span>
                    
                    <!-- Nhãn số lượng tồn kho -->
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded bg-slate-100 text-slate-700 border border-slate-200">Tồn: {{ formatQty(p.quantity) }}</span>
                  </div>
                  <div class="wh-row-locs">
                    <p v-if="!p.locations||!p.locations.length" class="wh-no-loc">Chưa có vị trí</p>
                    <div v-for="(loc,i) in p.locations" :key="loc.id" class="wh-loc-item mb-2">
                      <span class="wh-loc-num mt-1">{{ i+1 }}</span>
                      <div class="flex flex-row flex-wrap items-center gap-1">
                        <template v-for="(crumb, idx) in getLocationPath(loc.location_id)" :key="crumb.id">
                          <span v-if="idx > 0" class="text-slate-400 text-[11px] select-none">›</span>
                          <span
                            @click="selectLocation(crumb.id)"
                            class="wh-location-crumb text-[11px] font-bold bg-slate-100 hover:bg-blue-100 text-slate-600 hover:text-blue-600 px-2 py-0.5 rounded cursor-pointer transition-colors border border-slate-200"
                            title="Lọc theo vị trí này"
                          >
                            {{ crumb.name }}
                          </span>
                        </template>
                        <span v-if="!getLocationPath(loc.location_id).length" class="text-[11px] italic text-slate-400">Vị trí không xác định</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phần ảnh vị trí: Nằm sát bên cạnh phần chữ -->
                <div class="wh-info-locimages">
                  <!-- Trường hợp: Có đúng 1 ảnh vị trí -->
                  <div v-if="p.location_images && p.location_images.length === 1" class="wh-row-locimg-right cursor-pointer" @click="openLocImgViewer(p, 0)">
                    <img :src="p.location_images[0]" class="wh-locimg-right-img" />
                  </div>
                  <!-- Trường hợp: Có nhiều hơn 1 ảnh vị trí -->
                  <div v-else-if="p.location_images && p.location_images.length > 1" class="wh-loc-thumb-list">
                    <div v-for="(img, idx) in p.location_images" :key="img" class="wh-loc-thumb-item" @click="openLocImgViewer(p, idx)">
                      <img :src="img" />
                    </div>
                  </div>
                  <!-- Trường hợp: Chưa có ảnh vị trí -->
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
    
    <!-- Modal Thêm/Sửa Sản Phẩm -->
    <Modal :show="showModal" @close="closeModal">
      <div class="p-6 bg-white">
        <h2 class="text-xl font-black mb-5 text-slate-800">{{ editingProduct?'Sửa sản phẩm':'Thêm sản phẩm mới' }}</h2>
        <div class="space-y-5">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="wh-lbl">Tên sản phẩm</label>
              <input v-model="form.name" type="text" class="wh-input w-full" placeholder="Nhập tên sản phẩm" />
            </div>
            <div>
              <label class="wh-lbl">Loại sản phẩm</label>
              <select v-model="form.type" class="wh-input w-full">
                <option value="material">Nguyên vật liệu</option>
                <option value="semi_finished">Bán thành phẩm</option>
                <option value="finished">Thành phẩm</option>
              </select>
            </div>
          </div>
          <div>
            <label class="wh-lbl">Tồn kho hiện tại</label>
            <input v-model.number="form.quantity" type="number" step="0.01" min="0" class="wh-input w-full" placeholder="Nhập số lượng" />
          </div>
          <div>
            <div class="flex justify-between items-center mb-2">
              <label class="wh-lbl">Vị trí lưu trữ (Bấm chọn nhiều ngăn)</label>
            </div>
            <!-- MỚI: Location Selector Grid -->
            <div class="border border-slate-200 rounded-lg p-4 bg-slate-50 max-h-[300px] overflow-y-auto">
                <WarehouseLocationGridNode 
                  v-for="node in locationTree" 
                  :key="'mod'+node.id" 
                  :node="node"
                  :active-ids="form.locations.map(l => l.id)"
                  @select="toggleModalLocation"
                  @add="openLocationModal"
                  @edit="openEditLocationModal"
                  @delete="confirmDeleteLocation"
                />
                <div v-if="!locationTree.length" class="text-center py-4 text-slate-400 text-sm">
                  Chưa có vị trí nào. Nhấn + để thêm.
                </div>
            </div>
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
    
    <!-- Modal Thêm/Sửa Location -->
    <Modal :show="showLocationModal" @close="closeLocationModal" maxWidth="md">
        <div class="p-6 bg-white rounded-xl">
            <h2 class="text-xl font-black mb-5 text-slate-800">{{ locationForm.id ? 'Sửa Thư Mục' : 'Thêm Thư Mục Mới' }}</h2>
            <div class="mb-4 text-sm text-slate-600 bg-blue-50 p-3 rounded" v-if="locationForm.parent_id">
                  : <strong>{{ getLocationPath(locationForm.parent_id) }}</strong>
            </div>
            <div class="mb-4">
                <label class="wh-lbl">Tên thư mục (Tầng/Kệ/Ngăn...)</label>
                <input v-model="locationForm.name" type="text" class="wh-input w-full" placeholder="Ví dụ: Tầng 1, Kệ B, Ngăn 2..." autofocus @keyup.enter="saveLocation" />
            </div>
            <div class="flex justify-end gap-3">
                <button @click="closeLocationModal" class="wh-btn-cancel">Hủy</button>
                <button @click="saveLocation" class="wh-btn-save" :disabled="savingLoc">{{ savingLoc?'Đang lưu...':'Lưu' }}</button>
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

    <!-- Delete Confirmations -->
    <Modal :show="confirmDeleteModal" @close="closeDeleteModal" maxWidth="md">
      <div class="p-6 text-center bg-white rounded-xl">
        <h3 class="text-lg font-bold text-slate-800 mb-2">Xác nhận xóa</h3>
        <p class="text-sm text-slate-500 mb-6 px-2 leading-relaxed">
          Bạn có chắc chắn muốn xóa {{ isDeletingLocation ? 'thư mục' : 'sản phẩm' }} <strong class="text-slate-800 font-extrabold">"{{ itemToDelete?.name }}"</strong>? 
          <br/><span v-if="isDeletingLocation" class="text-red-500 mt-2 block">Cảnh báo: Nếu đây là thư mục cha, tất cả các thư mục con bên trong cũng sẽ bị xóa!</span>
        </p>
        <div class="flex gap-3 justify-center">
          <button @click="closeDeleteModal" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 font-bold text-sm">Hủy bỏ</button>
          <button @click="confirmDelete" :disabled="deleting" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-sm flex items-center gap-2">
            <span v-if="deleting" class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span>
            {{ deleting ? 'Đang xóa...' : 'Xóa' }}
          </button>
        </div>
      </div>
    </Modal>
  </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import WarehouseLocationGridNode from '@/Components/WarehouseLocationGridNode.vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';

export default {
  components: { AuthenticatedLayout, WarehouseLocationGridNode, Modal },
  data() {
    return {
      locationTree: [],
      flatLocationsMap: {},
      products: [],
      searchQuery: '',
      activeLocationId: null,
      
      showModal: false, editingProduct: null, saving: false,
      form: { name: '', locations: [], existingImages: [], existingLocImgs: [] },
      newImages: [], newPreviews: [],
      newLocImgs: [], locImgPreviews: [],
      
      showViewer: false, viewProd: null, viewImg: null, viewType: 'product',
      pageLimit: 10,
      
      confirmDeleteModal: false,
      itemToDelete: null,
      isDeletingLocation: false,
      deleting: false,

      // Location CRUD
      showLocationModal: false,
      savingLoc: false,
      locationForm: { id: null, parent_id: null, name: '' }
    };
  },
  mounted() {
    if (this.$page.props.auth.user.current_warehouse_id) {
        this.loadLocations();
        this.loadProducts();
    }
  },
  watch: {
    '$page.props.auth.user.current_warehouse_id': {
      handler(newId, oldId) {
        if (newId && newId !== oldId) {
          this.loadLocations();
          this.loadProducts();
          this.clearFilter();
        }
      }
    }
  },
  computed: {
    flatLocations() {
      // Create a flat list with prefixes for the dropdown select
      const result = [];
      const traverse = (nodes, prefix = '') => {
        for (const node of nodes) {
          result.push({ id: node.id, label: prefix + node.name });
          if (node.children && node.children.length) {
            traverse(node.children, prefix + '-- ');
          }
        }
      };
      traverse(this.locationTree);
      return result;
    },
    filteredProducts() {
      let list = this.products;
      if (this.activeLocationId) {
        // Collect all descendant IDs including self
        const descendantIds = this.getDescendantIds(this.activeLocationId);
        list = list.filter(p => p.locations && p.locations.some(l => descendantIds.includes(l.location_id)));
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
    async loadLocations() {
        try {
            const r = await axios.get('/warehouse/locations');
            this.locationTree = r.data;
            this.buildFlatMap(this.locationTree);
        } catch(e) { console.error(e); }
    },
    buildFlatMap(nodes, parentPath = []) {
        for (const node of nodes) {
            const currentPath = [...parentPath, { id: node.id, name: node.name }];
            this.flatLocationsMap[node.id] = currentPath;
            if (node.children) this.buildFlatMap(node.children, currentPath);
        }
    },
    getLocationPath(id) {
        return this.flatLocationsMap[id] || [];
    },
    getDescendantIds(nodeId) {
        let ids = [nodeId];
        const findNode = (nodes) => {
            for (const n of nodes) {
                if (n.id === nodeId) return n;
                if (n.children) {
                    const found = findNode(n.children);
                    if (found) return found;
                }
            }
            return null;
        };
        const node = findNode(this.locationTree);
        if (node) {
            const collect = (n) => {
                if (n.children) {
                    n.children.forEach(c => {
                        ids.push(c.id);
                        collect(c);
                    });
                }
            };
            collect(node);
        }
        return ids;
    },
    async loadProducts() {
      try { const r = await axios.get('/warehouse/products'); this.products = r.data; } catch(e) { console.error(e); }
    },
    selectLocation(id) {
      if (this.activeLocationId === id) {
          this.activeLocationId = null;
      } else {
          this.activeLocationId = id;
      }
    },
    clearFilter() {
      this.activeLocationId = null;
      this.searchQuery = '';
    },
    
    // Toggle location inside the Add Product Modal (Multi-select support)
    toggleModalLocation(id) {
        const index = this.form.locations.findIndex(l => l.id === id);
        if (index !== -1) {
            this.form.locations.splice(index, 1);
        } else {
            this.form.locations.push({ id });
        }
    },
    
    // Product CRUD Modal
    openAddModal() {
      this.editingProduct = null;
      this.form = { name: '', type: 'material', quantity: 0, locations: [], existingImages: [], existingLocImgs: [] };
      this.newImages = []; this.newPreviews = [];
      this.newLocImgs = []; this.locImgPreviews = [];
      this.showModal = true;
    },
    openEditModal(p) {
      this.editingProduct = p;
      this.form = {
        name: p.name,
        type: p.type || 'material',
        quantity: p.quantity || 0,
        locations: (p.locations || []).map(l => ({ id: l.location_id })),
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
        fd.append('type', this.form.type);
        fd.append('quantity', this.form.quantity || 0);
        fd.append('locations', JSON.stringify(this.form.locations.filter(l => l.id)));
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
      } catch(e) { console.error(e); const msg = e.response?.data?.errors ? JSON.stringify(e.response.data.errors) : e.message; alert('Lưu lỗi: ' + msg); }
      this.saving = false;
    },
    
    // Location CRUD
    openLocationModal(parentNode) {
        this.locationForm = { id: null, parent_id: parentNode ? parentNode.id : null, name: '' };
        this.showLocationModal = true;
    },
    openEditLocationModal(node) {
        this.locationForm = { id: node.id, parent_id: node.parent_id, name: node.name };
        this.showLocationModal = true;
    },
    closeLocationModal() {
        this.showLocationModal = false;
    },
    async saveLocation() {
        if (!this.locationForm.name.trim()) return;
        this.savingLoc = true;
        try {
            if (this.locationForm.id) {
                await axios.put(`/warehouse/locations/${this.locationForm.id}`, this.locationForm);
            } else {
                await axios.post('/warehouse/locations', this.locationForm);
            }
            await this.loadLocations();
            this.closeLocationModal();
        } catch(e) {
            console.error(e); alert('Lỗi lưu vị trí');
        }
        this.savingLoc = false;
    },
    
    // Deletions
    doDelete(p) {
      this.itemToDelete = p;
      this.isDeletingLocation = false;
      this.confirmDeleteModal = true;
    },
    confirmDeleteLocation(node) {
      this.itemToDelete = node;
      this.isDeletingLocation = true;
      this.confirmDeleteModal = true;
    },
    closeDeleteModal() {
      this.confirmDeleteModal = false;
      this.itemToDelete = null;
    },
    async confirmDelete() {
      if (!this.itemToDelete) return;
      this.deleting = true;
      try {
        if (this.isDeletingLocation) {
            await axios.delete(`/warehouse/locations/${this.itemToDelete.id}`);
            if (this.activeLocationId === this.itemToDelete.id) this.activeLocationId = null;
            await this.loadLocations();
        } else {
            await axios.delete(`/warehouse/products/${this.itemToDelete.id}`);
            await this.loadProducts();
        }
        this.closeDeleteModal();
      } catch(e) {
        console.error(e); alert('Lỗi khi xóa!');
      } finally {
        this.deleting = false;
      }
    },
    
    // Images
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
    formatQty(val) { return Number(val) % 1 === 0 ? Number(val) : Number(val).toFixed(2); },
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
/* MAIN */
.wh-main { flex:1; min-width:0; display:flex; flex-direction:column; gap:10px; }
.wh-main-hd { display:flex; justify-content:space-between; align-items:center; padding:14px 20px; background:#fff; border-radius:13px; border:1px solid #e2e8f0; }
.wh-add-btn { padding:9px 20px; background:linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; border:none; border-radius:10px; font-size:13px; font-weight:800; cursor:pointer; transition:.2s; box-shadow:0 4px 12px rgba(99,102,241,.25); }
.wh-add-btn:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(99,102,241,.35); }
.wh-empty { text-align:center; padding:60px 20px; background:#fff; border-radius:16px; border:2px dashed #e2e8f0; color:#94a3b8; }
/* ROW CARD */
.wh-row { background:#fff; border:1px solid #e2e8f0; border-radius:14px; display:flex; align-items:stretch; overflow:hidden; transition:.2s; box-shadow:0 2px 8px rgba(0,0,0,.03); }
.wh-row:hover { box-shadow:0 8px 28px rgba(0,0,0,.09); border-color:#c7d2fe; transform:translateY(-2px); }
/* CỘT TRÁI: Ảnh sản phẩm */
.wh-row-prodimg-left { width: 120px; min-width: 120px; position: relative; overflow: hidden; border-right: 1px solid #f1f5f9; background: #f8fafc; cursor: pointer; display: block; padding: 0; }
.wh-prodimg-left-img { width: 100%; height: 100%; object-fit: cover; transition: .4s; }
.wh-row-prodimg-left:hover .wh-prodimg-left-img { transform: scale(1.05); }
.wh-no-prodimg-left { width: 100%; height: 100%; min-height: 110px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; color: #94a3b8; }
.wh-no-prodimg-left span { font-size: 28px; }
.wh-no-prodimg-left p { font-size: 10px; font-weight: 600; color: #94a3b8; text-align: center; }
/* CỘT GIỮA */
.wh-row-info { flex: 1; padding: 14px 18px; display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 20px; min-width: 0; border-right: 1px solid #f1f5f9; }
.wh-info-text { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 10px; }
.wh-info-locimages { flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
.wh-row-name { font-size:15px; font-weight:800; color:#0f172a; line-height:1.35; }
.wh-row-locs { display:flex; flex-direction:column; gap:6px; }
.wh-no-loc { font-size:12px; color:#94a3b8; font-style:italic; }
.wh-loc-item { display:flex; align-items:center; gap:5px; flex-wrap:wrap; }
.wh-loc-num { width:18px; height:18px; background:linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; border-radius:50%; font-size:9px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
/* CỘT PHẢI */
.wh-row-actions-right { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; padding: 12px 16px; min-width: 64px; }
.wh-row-locimg-right { width: 100px; height: 90px; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; position: relative; background: #fffbeb; flex-shrink: 0; }
.wh-row-locimg-right img { width: 100%; height: 100%; object-fit: cover; transition: .4s; }
.wh-row-locimg-right:hover img { transform: scale(1.06); }
.wh-no-locimg-right { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; }
.wh-no-locimg-right span { font-size: 24px; }
.wh-no-locimg-right p { font-size: 9px; font-weight: 600; color: #d97706; text-align: center; }
.wh-loc-thumb-list { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; max-width: 130px; }
.wh-loc-thumb-item { width: 56px; height: 56px; border-radius: 8px; overflow: hidden; border: 1px solid #fef3c7; background: #fffbeb; cursor: pointer; transition: .2s; }
.wh-loc-thumb-item:hover { transform: scale(1.06); border-color: #f59e0b; box-shadow: 0 4px 12px rgba(245,158,11,0.15); }
.wh-loc-thumb-item img { width: 100%; height: 100%; object-fit: cover; }
.wh-more-badge { position: absolute; bottom: 4px; right: 4px; background: rgba(0,0,0,.65); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 5px; }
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

/* New class for location crumbs to align horizontally */
.wh-location-crumb {
  display: inline-block;
  min-width: 60px;
  text-align: center;
}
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
