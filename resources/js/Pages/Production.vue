<template>
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <span class="px-3 py-1.5 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-sm font-bold shadow-sm">
          🏬 {{ $page.props.auth.user.current_warehouse?.name || 'Chưa Chọn Kho' }}
        </span>
      </div>
    </template>


    <div class="bg-slate-100 min-h-screen" style="display:flex; flex-direction:row;">

      <!-- ══════════════════════════════════════════════
           SIDEBAR TRÁI — DANH MỤC ĐIỀU HƯỚNG
      ══════════════════════════════════════════════ -->
      <aside class="prod-sidebar">
        <div class="prod-sidebar-brand">
          <span class="text-[10px] font-black tracking-widest uppercase text-slate-400/80">Phân hệ</span>
        </div>

        <!-- NHÓM: GIÁM SÁT (label) -->
        <div class="prod-section-label">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2" />
          </svg>
          Giám Sát
        </div>

        <!-- ITEM: Bảng Theo Dõi Trực Quan -->
        <button
          @click="activeSection = 'flow_board'; activeTab = 'flow_board'; loadFlowBoardData();"
          class="prod-nav-flat-item"
          :class="activeSection === 'flow_board' ? 'active-amber' : ''"
        >
          <div class="prod-flat-icon" :class="activeSection === 'flow_board' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-500'">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
            </svg>
          </div>
          <span>Bảng Theo Dõi Trực Quan</span>
          <span v-if="activeSection === 'flow_board'" class="prod-nav-active-dot bg-amber-500 ml-auto"></span>
        </button>

        <!-- NHÓM: THIẾT LẬP BOM (label, không click) -->
        <div class="prod-section-label">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Hệ Thống BOM
        </div>

        <!-- ITEM: Danh Mục -->
        <button
          @click="activeSection = 'bom_setup'; activeTab = 'categories'"
          class="prod-nav-flat-item"
          :class="activeSection === 'bom_setup' && activeTab === 'categories' ? 'active-blue' : ''"
        >
          <div class="prod-flat-icon" :class="activeSection === 'bom_setup' && activeTab === 'categories' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500'">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
          </div>
          <span>Danh Mục Vật Tư</span>
          <span v-if="activeSection === 'bom_setup' && activeTab === 'categories'" class="prod-nav-active-dot ml-auto"></span>
        </button>

        <!-- ITEM: Công Thức BOM -->
        <button
          @click="activeSection = 'bom_setup'; activeTab = 'bom'"
          class="prod-nav-flat-item"
          :class="activeSection === 'bom_setup' && activeTab === 'bom' ? 'active-blue' : ''"
        >
          <div class="prod-flat-icon" :class="activeSection === 'bom_setup' && activeTab === 'bom' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500'">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <span>Công Thức BOM</span>
          <span v-if="activeSection === 'bom_setup' && activeTab === 'bom'" class="prod-nav-active-dot ml-auto"></span>
        </button>

        <!-- DIVIDER -->
        <div class="prod-sidebar-divider">
          <span>Thực thi</span>
        </div>

        <!-- NHÓM: SẢN XUẤT (label, không click) -->
        <div class="prod-section-label">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
          </svg>
          Sản Xuất
        </div>

        <!-- ITEM: Lệnh Sản Xuất -->
        <button
          @click="activeSection = 'production'; activeTab = 'orders'"
          class="prod-nav-flat-item"
          :class="activeSection === 'production' ? 'active-green' : ''"
        >
          <div class="prod-flat-icon" :class="activeSection === 'production' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500'">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
          </div>
          <span>Lệnh Sản Xuất</span>
          <span v-if="activeSection === 'production'" class="prod-nav-active-dot bg-emerald-500 ml-auto"></span>
        </button>

        <!-- SPACER + BOTTOM INFO -->
        <div class="mt-auto pt-6 px-4 pb-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
            <div class="text-[9px] font-black text-slate-400 tracking-wider uppercase mb-1.5">Kho Hiện Tại</div>
            <div class="text-xs font-extrabold text-slate-700 truncate">
              {{ $page.props.auth.user.current_warehouse?.name || '—' }}
            </div>
            <div class="flex gap-1 mt-2 flex-wrap">
              <span class="px-1.5 py-0.5 bg-sky-100 text-sky-700 rounded text-[9px] font-bold">{{ materials.length }} NL</span>
              <span class="px-1.5 py-0.5 bg-amber-100 text-amber-700 rounded text-[9px] font-bold">{{ semiFinished.length }} BTP</span>
              <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-700 rounded text-[9px] font-bold">{{ finished.length }} TP</span>
            </div>
          </div>
        </div>
      </aside>

      <!-- ══════════════════════════════════════════════
           MAIN CONTENT AREA
      ══════════════════════════════════════════════ -->
      <div class="prod-main-content">

        <!-- Kho Chưa Chọn -->
        <div v-if="!$page.props.auth.user.current_warehouse_id" class="text-center py-24 bg-white rounded-2xl shadow-sm border border-slate-200 m-6">
          <span class="text-6xl block mb-4">🏬</span>
          <h3 class="text-xl font-bold text-slate-700">Vui lòng chọn Kho Hàng từ menu góc phải bên trên!</h3>
          <p class="text-sm text-slate-400 mt-2">Chọn kho để có thể sử dụng phân hệ quản lý sản xuất.</p>
        </div>

        <div v-else class="p-6 flex flex-col gap-5">

          <!-- ══════════ SECTION A: THIẾT LẬP BOM ══════════ -->
          <template v-if="activeSection === 'bom_setup'">


            <!-- TAB: DANH MỤC CRUD -->
            <div v-if="activeTab === 'categories'" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
              <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                <div>
                  <h3 class="text-lg font-bold text-slate-800">Danh Sách Vật Tư & Sản Phẩm</h3>
                  <p class="text-xs text-slate-500 mt-0.5">Quản lý Nguyên liệu, Bán thành phẩm và Thành phẩm</p>
                </div>
                <div class="flex gap-3">
                  <input
                    v-model="productSearch"
                    type="text"
                    placeholder="Tìm theo tên hoặc mã..."
                    class="px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none w-64 bg-slate-50/50"
                  />
                  <button @click="openAddProductModal" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl text-sm font-bold hover:shadow-lg transition-all cursor-pointer whitespace-nowrap">
                    + Thêm Vật Tư
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- NGUYÊN LIỆU -->
                <div class="bg-sky-50/40 p-4 rounded-xl border border-sky-100">
                  <div class="flex justify-between items-center mb-3">
                    <span class="font-extrabold text-sm text-sky-800 tracking-wider uppercase flex items-center gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-full bg-sky-500 shadow-sm shadow-sky-300"></span>
                      Nguyên Liệu
                    </span>
                    <span class="px-2 py-0.5 text-xs bg-sky-100 text-sky-800 rounded-full font-extrabold">{{ materials.length }}</span>
                  </div>
                  <div class="space-y-2.5 max-h-[480px] overflow-y-auto pr-1">
                    <div v-for="item in materials" :key="item.id" class="p-3 bg-white border border-slate-100 hover:border-sky-200 rounded-xl transition-all duration-150 group relative shadow-xs hover:shadow-sm">
                      <div class="flex justify-between items-start">
                        <div class="min-w-0 flex-1">
                          <h4 class="font-extrabold text-slate-800 text-sm leading-snug truncate pr-1">{{ item.name }}</h4>
                          <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ item.code || 'N/A' }}</span>
                        </div>
                        <div class="text-right ml-2 flex-shrink-0">
                          <span class="font-black text-slate-800 text-sm block">{{ formatQty(item.quantity) }}</span>
                          <span class="text-[9px] text-slate-400 font-bold block">Tồn kho</span>
                        </div>
                      </div>
                      <div class="absolute right-2 bottom-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="openEditProductModal(item)" class="p-1 text-slate-500 hover:text-blue-600 bg-slate-50 hover:bg-blue-50 border border-slate-100 rounded cursor-pointer text-xs" title="Sửa">✏️</button>
                        <button @click="doDeleteProduct(item)" class="p-1 text-slate-500 hover:text-red-600 bg-slate-50 hover:bg-red-50 border border-slate-100 rounded cursor-pointer text-xs" title="Xóa">🗑️</button>
                      </div>
                    </div>
                    <div v-if="!materials.length" class="text-center py-8 text-slate-400 text-sm">Chưa có nguyên liệu.</div>
                  </div>
                </div>

                <!-- BÁN THÀNH PHẨM -->
                <div class="bg-amber-50/40 p-4 rounded-xl border border-amber-100">
                  <div class="flex justify-between items-center mb-3">
                    <span class="font-extrabold text-sm text-amber-800 tracking-wider uppercase flex items-center gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shadow-sm shadow-amber-300"></span>
                      Bán Thành Phẩm
                    </span>
                    <span class="px-2 py-0.5 text-xs bg-amber-100 text-amber-800 rounded-full font-extrabold">{{ semiFinished.length }}</span>
                  </div>
                  <div class="space-y-2.5 max-h-[480px] overflow-y-auto pr-1">
                    <div v-for="item in semiFinished" :key="item.id" class="p-3 bg-white border border-slate-100 hover:border-amber-200 rounded-xl transition-all duration-150 group relative shadow-xs hover:shadow-sm">
                      <div class="flex justify-between items-start">
                        <div class="min-w-0 flex-1">
                          <h4 class="font-extrabold text-slate-800 text-sm leading-snug truncate pr-1">{{ item.name }}</h4>
                          <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ item.code || 'N/A' }}</span>
                        </div>
                        <div class="text-right ml-2 flex-shrink-0">
                          <span class="font-black text-slate-800 text-sm block">{{ formatQty(item.quantity) }}</span>
                          <span class="text-[9px] text-slate-400 font-bold block">Tồn kho</span>
                        </div>
                      </div>
                      <div class="absolute right-2 bottom-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="openEditProductModal(item)" class="p-1 text-slate-500 hover:text-blue-600 bg-slate-50 hover:bg-blue-50 border border-slate-100 rounded cursor-pointer text-xs" title="Sửa">✏️</button>
                        <button @click="doDeleteProduct(item)" class="p-1 text-slate-500 hover:text-red-600 bg-slate-50 hover:bg-red-50 border border-slate-100 rounded cursor-pointer text-xs" title="Xóa">🗑️</button>
                      </div>
                    </div>
                    <div v-if="!semiFinished.length" class="text-center py-8 text-slate-400 text-sm">Chưa có bán thành phẩm.</div>
                  </div>
                </div>

                <!-- THÀNH PHẨM -->
                <div class="bg-emerald-50/40 p-4 rounded-xl border border-emerald-100">
                  <div class="flex justify-between items-center mb-3">
                    <span class="font-extrabold text-sm text-emerald-800 tracking-wider uppercase flex items-center gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm shadow-emerald-300"></span>
                      Thành Phẩm
                    </span>
                    <span class="px-2 py-0.5 text-xs bg-emerald-100 text-emerald-800 rounded-full font-extrabold">{{ finished.length }}</span>
                  </div>
                  <div class="space-y-2.5 max-h-[480px] overflow-y-auto pr-1">
                    <div v-for="item in finished" :key="item.id" class="p-3 bg-white border border-slate-100 hover:border-emerald-200 rounded-xl transition-all duration-150 group relative shadow-xs hover:shadow-sm">
                      <div class="flex justify-between items-start">
                        <div class="min-w-0 flex-1">
                          <h4 class="font-extrabold text-slate-800 text-sm leading-snug truncate pr-1">{{ item.name }}</h4>
                          <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ item.code || 'N/A' }}</span>
                        </div>
                        <div class="text-right ml-2 flex-shrink-0">
                          <span class="font-black text-slate-800 text-sm block">{{ formatQty(item.quantity) }}</span>
                          <span class="text-[9px] text-slate-400 font-bold block">Tồn kho</span>
                        </div>
                      </div>
                      <div class="absolute right-2 bottom-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="openEditProductModal(item)" class="p-1 text-slate-500 hover:text-blue-600 bg-slate-50 hover:bg-blue-50 border border-slate-100 rounded cursor-pointer text-xs" title="Sửa">✏️</button>
                        <button @click="doDeleteProduct(item)" class="p-1 text-slate-500 hover:text-red-600 bg-slate-50 hover:bg-red-50 border border-slate-100 rounded cursor-pointer text-xs" title="Xóa">🗑️</button>
                      </div>
                    </div>
                    <div v-if="!finished.length" class="text-center py-8 text-slate-400 text-sm">Chưa có thành phẩm.</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- TAB: CÔNG THỨC BOM -->
            <div v-if="activeTab === 'bom'" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 min-h-[500px]">

                <!-- LEFT SELECTOR -->
                <div class="lg:col-span-4 border-r border-slate-100 pr-6">
                  <h3 class="font-bold text-slate-800 mb-1 text-sm tracking-wide uppercase">Chọn Sản Phẩm</h3>
                  <p class="text-xs text-slate-400 mb-4">Chỉ Bán thành phẩm & Thành phẩm mới cần định mức BOM</p>
                  <div class="space-y-2 max-h-[540px] overflow-y-auto">
                    <div
                      v-for="p in bomProducts"
                      :key="p.id"
                      @click="selectBomProduct(p)"
                      :class="selectedBomProduct?.id === p.id ? 'bg-blue-50 border-blue-300 shadow-sm' : 'bg-slate-50 hover:bg-slate-100 border-slate-200'"
                      class="p-3 border rounded-xl cursor-pointer transition-all duration-150"
                    >
                      <div class="flex justify-between items-center">
                        <div class="min-w-0 flex-1">
                          <div class="text-sm font-extrabold text-slate-800 truncate">{{ p.name }}</div>
                          <span class="text-[10px] font-mono text-slate-400">{{ p.code || 'N/A' }}</span>
                        </div>
                        <span
                          :class="p.bom_components && p.bom_components.length ? 'bg-green-100 text-green-700 border-green-200' : 'bg-slate-200 text-slate-500 border-slate-300'"
                          class="ml-2 px-2 py-0.5 text-[9px] rounded-full font-extrabold uppercase border flex-shrink-0"
                        >
                          {{ p.bom_components && p.bom_components.length ? `${p.bom_components.length} LK` : 'Trống' }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- RIGHT CONFIG -->
                <div class="lg:col-span-8 flex flex-col">
                  <div v-if="!selectedBomProduct" class="m-auto text-center py-20 text-slate-400">
                    <span class="text-5xl block mb-3">🧪</span>
                    <p class="font-semibold">Chọn một sản phẩm ở cột trái để cấu hình công thức BOM!</p>
                  </div>

                  <div v-else class="flex flex-col flex-1">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100 mb-4">
                      <div>
                        <h4 class="font-extrabold text-slate-800 text-lg leading-tight">{{ selectedBomProduct.name }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                          <span class="px-2 py-0.5 text-[10px] font-mono bg-blue-100 text-blue-700 rounded font-extrabold">{{ selectedBomProduct.code }}</span>
                          <span class="text-xs text-slate-400">Tồn: {{ formatQty(selectedBomProduct.quantity) }} cái</span>
                        </div>
                      </div>
                    </div>

                    <div class="flex-1 space-y-3 mb-6">
                      <h5 class="font-bold text-slate-700 text-xs tracking-wider uppercase mb-2">Định mức linh kiện:</h5>

                      <div v-for="(comp, index) in bomFormComponents" :key="index" class="flex gap-3 items-center bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <div class="flex-1">
                          <select v-model="comp.component_id" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-blue-500">
                            <option value="" disabled>-- Chọn linh kiện --</option>
                            <option
                              v-for="avail in allProducts"
                              :key="avail.id"
                              :value="avail.id"
                              :disabled="avail.id === selectedBomProduct.id"
                            >
                              [{{ avail.type === 'material' ? 'NL' : 'BTP' }}] {{ avail.name }} ({{ avail.code }})
                            </option>
                          </select>
                        </div>
                        <div class="w-28">
                          <input
                            v-model.number="comp.quantity"
                            type="number"
                            step="0.001"
                            min="0.001"
                            placeholder="Số lượng"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500"
                          />
                        </div>
                        <button @click="removeBomFormItem(index)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg cursor-pointer transition">✕</button>
                      </div>

                      <button @click="addBomFormItem" class="text-blue-600 hover:text-blue-800 text-sm font-extrabold flex items-center gap-1 py-2 px-3 hover:bg-blue-50 rounded-lg cursor-pointer transition">
                        + Thêm dòng linh kiện
                      </button>
                    </div>

                    <div class="flex gap-3 justify-end pt-4 border-t border-slate-100">
                      <button
                        @click="saveBomFormula"
                        :disabled="savingBom || !bomFormComponents.length"
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:shadow-md text-white rounded-xl text-sm font-bold flex items-center gap-2 cursor-pointer transition"
                      >
                        {{ savingBom ? 'Đang lưu...' : '💾 Lưu Định Mức BOM' }}
                      </button>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </template>
          <template v-if="activeSection === 'production'">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

              <!-- ════ LEFT PANEL: CHỌN SẢN PHẨM ════ -->
              <div class="lg:col-span-5 flex flex-col gap-4">

                <!-- TIÊU ĐỀ -->
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-extrabold text-slate-800 text-base">Chọn Sản Phẩm Cần Sản Xuất</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Tick chọn nhiều sản phẩm rồi nhập số lượng</p>
                  </div>
                  <span class="px-2.5 py-1 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-[10px] font-black">
                    {{ batchItems.filter(i => i.selected).length }} / {{ batchItems.length }} đã chọn
                  </span>
                </div>

                <!-- DANH SÁCH SẢN PHẨM CÓ THỂ SẢN XUẤT -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                  <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
                    <input
                      type="checkbox"
                      :checked="batchItems.every(i => i.selected)"
                      @change="toggleAllBatch"
                      class="w-4 h-4 rounded accent-blue-600 cursor-pointer"
                    />
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Chọn tất cả</span>
                  </div>

                  <div class="divide-y divide-slate-100 max-h-[460px] overflow-y-auto">
                    <div
                      v-for="item in batchItems"
                      :key="item.id"
                      class="flex items-center gap-3 px-4 py-3 transition-colors"
                      :class="item.selected ? 'bg-blue-50/40' : 'hover:bg-slate-50'"
                    >
                      <!-- Checkbox -->
                      <input
                        type="checkbox"
                        v-model="item.selected"
                        class="w-4 h-4 rounded accent-blue-600 cursor-pointer flex-shrink-0"
                      />

                      <!-- Product Info -->
                      <div class="flex-1 min-w-0">
                        <div class="font-extrabold text-slate-800 text-sm truncate">{{ item.name }}</div>
                        <div class="flex items-center gap-2 mt-0.5">
                          <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ item.code }}</span>
                          <span
                            :class="item.has_bom ? 'text-emerald-600 bg-emerald-50' : 'text-slate-400 bg-slate-100'"
                            class="text-[9px] font-bold px-1.5 py-0.5 rounded"
                          >
                            {{ item.has_bom ? '✓ Có BOM' : '✗ Chưa BOM' }}
                          </span>
                        </div>
                      </div>

                      <!-- Quantity Input -->
                      <div class="w-24 flex-shrink-0">
                        <input
                          v-model.number="item.qty"
                          type="number"
                          min="1"
                          :disabled="!item.selected"
                          class="w-full px-2 py-1.5 border rounded-lg text-sm text-center font-bold transition-all focus:outline-none"
                          :class="item.selected
                            ? 'border-blue-300 bg-white text-slate-800 focus:border-blue-500'
                            : 'border-slate-100 bg-slate-50 text-slate-300 cursor-not-allowed'"
                          placeholder="SL"
                        />
                      </div>
                    </div>

                    <div v-if="!batchItems.length" class="p-8 text-center text-slate-400 text-sm">
                      Chưa có sản phẩm nào có BOM. Hãy thiết lập BOM trước!
                    </div>
                  </div>
                </div>

                <!-- NÚT TÍNH TOÁN -->
                <button
                  @click="calculateBatch"
                  :disabled="calculatingBatch || !batchItems.some(i => i.selected)"
                  class="w-full py-3 rounded-xl text-sm font-extrabold transition-all flex items-center justify-center gap-2"
                  :class="batchItems.some(i => i.selected)
                    ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md hover:shadow-lg hover:scale-[1.01] active:scale-[0.99] cursor-pointer'
                    : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                >
                  <svg v-if="!calculatingBatch" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                  </svg>
                  <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                  </svg>
                  {{ calculatingBatch ? 'Đang tính...' : '🔍 Tính Toán Nguyên Liệu' }}
                </button>

              </div>

              <!-- ════ RIGHT PANEL: KẾT QUẢ ════ -->
              <div class="lg:col-span-7 flex flex-col gap-4">

                <!-- PLACEHOLDER khi chưa tính -->
                <div v-if="!batchResult" class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center justify-center py-20 text-slate-400">
                  <svg class="w-14 h-14 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                  <p class="font-semibold text-sm">Chọn sản phẩm và bấm "Tính Toán Nguyên Liệu"</p>
                  <p class="text-xs mt-1 text-slate-300">Hệ thống sẽ tự bung BOM và tổng hợp toàn bộ nguyên liệu cần</p>
                </div>

                <template v-if="batchResult">

                  <!-- BREAKDOWN THEO SẢN PHẨM -->
                  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
                      <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs">📦</span>
                      <span class="font-extrabold text-slate-800 text-sm">Breakdown Theo Từng Sản Phẩm</span>
                    </div>

                    <div class="divide-y divide-slate-100">
                      <div v-for="row in batchResult.breakdown" :key="row.product_id" class="px-5 py-4">

                        <!-- Product header -->
                        <div class="flex items-center gap-2 mb-3">
                          <span class="font-extrabold text-slate-800 text-sm">{{ row.product_name }}</span>
                          <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ row.product_code }}</span>
                          <span class="ml-auto px-2.5 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-lg text-xs font-extrabold">
                            × {{ row.quantity }} cái
                          </span>
                        </div>

                        <!-- Material list -->
                        <div v-if="row.has_bom" class="space-y-1.5 pl-3 border-l-2 border-blue-100">
                          <div v-for="mat in row.materials" :key="mat.product_id" class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                              <span class="w-1.5 h-1.5 rounded-full bg-blue-300 flex-shrink-0"></span>
                              <span class="font-semibold text-slate-700">{{ mat.name }}</span>
                              <span class="font-mono text-slate-400 text-[10px]">{{ mat.code }}</span>
                            </div>
                            <span class="font-extrabold text-slate-800 tabular-nums">{{ formatQty(mat.needed) }}</span>
                          </div>
                        </div>
                        <div v-else class="text-xs text-rose-400 italic pl-3">⚠ Sản phẩm này chưa có công thức BOM!</div>

                      </div>
                    </div>
                  </div>

                  <!-- TỔNG CỘNG + SO TỒN KHO -->
                  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-2"
                      :class="batchResult.has_shortage ? 'bg-rose-50' : 'bg-emerald-50'"
                    >
                      <span class="text-base">{{ batchResult.has_shortage ? '❌' : '✅' }}</span>
                      <span class="font-extrabold text-sm" :class="batchResult.has_shortage ? 'text-rose-700' : 'text-emerald-700'">
                        Tổng Nguyên Liệu Cần — {{ batchResult.has_shortage ? 'CÒN THIẾU' : 'ĐỦ KHO' }}
                      </span>
                    </div>

                    <div class="overflow-x-auto">
                      <table class="w-full text-xs border-collapse">
                        <thead>
                          <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-2.5 text-left font-extrabold text-slate-600">Linh Kiện</th>
                            <th class="px-4 py-2.5 text-right font-extrabold text-slate-600">Tổng Cần</th>
                            <th class="px-4 py-2.5 text-right font-extrabold text-slate-600">Tồn Kho</th>
                            <th class="px-4 py-2.5 text-center font-extrabold text-slate-600">Trạng Thái</th>
                          </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                          <tr v-for="t in batchResult.total" :key="t.product_id"
                            :class="t.status ? 'hover:bg-emerald-50/30' : 'bg-rose-50/30 hover:bg-rose-50/50'"
                          >
                            <td class="px-4 py-3">
                              <span class="font-bold text-slate-800 block">{{ t.name }}</span>
                              <span class="text-[9px] font-mono text-slate-400">{{ t.code }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold text-slate-800 tabular-nums">
                              {{ formatQty(t.total_needed) }}
                            </td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums"
                              :class="t.status ? 'text-slate-600' : 'text-rose-500'">
                              {{ formatQty(t.stock) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                              <span v-if="t.status"
                                class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-extrabold">
                                ✅ Đủ
                              </span>
                              <span v-else
                                class="inline-flex items-center gap-1 px-2 py-0.5 bg-rose-100 text-rose-700 rounded-full text-[10px] font-extrabold whitespace-nowrap">
                                ❌ Thiếu {{ formatQty(t.shortage) }}
                              </span>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <!-- NÚT BẮT ĐẦU SẢN XUẤT -->
                    <div class="px-5 py-4 border-t border-slate-100 flex items-center gap-3">
                      <div class="flex-1 text-xs text-slate-400">
                        <span v-if="batchResult.has_shortage" class="text-rose-500 font-bold">⚠ Không đủ nguyên liệu — vui lòng nhập thêm kho trước!</span>
                        <span v-else class="text-emerald-600 font-bold">✓ Sẵn sàng sản xuất — tất cả nguyên liệu đủ!</span>
                      </div>
                      <button
                        @click="executeBatch"
                        :disabled="batchResult.has_shortage || executingBatch"
                        :class="batchResult.has_shortage
                          ? 'bg-slate-200 text-slate-400 cursor-not-allowed'
                          : 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-md hover:shadow-lg hover:scale-[1.01] active:scale-[0.99] cursor-pointer'"
                        class="px-6 py-2.5 rounded-xl text-sm font-extrabold transition-all flex items-center gap-2"
                      >
                        <svg v-if="!executingBatch" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        {{ executingBatch ? 'Đang sản xuất...' : '⚙️ Bắt Đầu Sản Xuất' }}
                      </button>
                    </div>
                  </div>

                  <!-- LỊCH SỬ LỆNH SAU KHI THỰC THI -->
                  <div v-if="productionOrders.length" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
                      <span class="font-extrabold text-slate-700 text-sm">📋 Lịch Sử Lệnh Sản Xuất</span>
                      <span class="ml-auto text-[10px] px-2 py-0.5 bg-slate-200 text-slate-600 rounded-full font-extrabold">{{ productionOrders.length }}</span>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-[260px] overflow-y-auto">
                      <div v-for="order in productionOrders.slice(0, 20)" :key="order.id"
                        class="px-4 py-3 flex items-center gap-3 hover:bg-slate-50">
                        <span class="font-mono text-[10px] text-slate-500 bg-slate-100 px-2 py-0.5 rounded flex-shrink-0">{{ order.code }}</span>
                        <div class="flex-1 min-w-0">
                          <div class="font-bold text-slate-800 text-xs truncate">{{ order.product?.name }}</div>
                          <div class="text-[10px] text-slate-400">SL: {{ order.quantity }} · {{ formatDate(order.created_at) }}</div>
                        </div>
                        <span :class="{
                          'bg-emerald-100 text-emerald-700': order.status === 'completed',
                          'bg-amber-100 text-amber-700': order.status === 'pending',
                          'bg-slate-200 text-slate-500': order.status === 'cancelled',
                        }" class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full flex-shrink-0">
                          {{ order.status === 'completed' ? 'Xong' : order.status === 'pending' ? 'Chờ' : 'Hủy' }}
                        </span>
                      </div>
                    </div>
                  </div>

                </template>

              </div>
            </div>
          </template>
          <template v-if="activeSection === 'flow_board'">
            <div class="flex flex-col gap-4">

              <!-- HEADER DASHBOARD -->
              <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex-wrap gap-3">
                <div>
                  <h3 class="text-base font-black text-slate-800 flex items-center gap-1.5">
                    <span class="text-xl">📊</span> Bảng Theo Dõi Công Đoạn Toàn Bộ Mạch
                  </h3>
                  <p class="text-[11px] text-slate-400 mt-0.5">Giám sát các trạng thái và số lượng sản phẩm ở từng công đoạn cùng lúc</p>
                </div>

                <div class="flex items-center gap-2.5 ml-auto flex-wrap sm:flex-nowrap">
                  <!-- PIPELINE SEARCH BAR -->
                  <div class="relative">
                    <input
                      v-model="pipelineSearch"
                      type="text"
                      placeholder="Tìm kiếm mạch..."
                      class="pl-7 pr-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none w-44 bg-slate-50/50 transition-all"
                    />
                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px]">🔍</span>
                  </div>

                  <button
                    @click="loadPipelineData"
                    :disabled="loadingPipeline"
                    class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold rounded-lg border border-slate-200 transition-all flex items-center gap-1.5 cursor-pointer"
                  >
                    <svg :class="loadingPipeline ? 'animate-spin' : ''" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17" />
                    </svg>
                    Làm mới
                  </button>
                </div>
              </div>

              <!-- LOADING STATE -->
              <div v-if="loadingPipeline && !pipelineProducts.length" class="flex flex-col items-center justify-center py-16 bg-white rounded-xl border border-slate-200 shadow-sm">
                <svg class="w-8 h-8 animate-spin text-blue-500 mb-2" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span class="text-xs text-slate-400 font-bold">Đang tải sơ đồ các mạch...</span>
              </div>

              <!-- EMPTY STATE (NO STAGES PRODUCTS AT ALL) -->
              <div v-else-if="!pipelineProducts.length" class="flex flex-col items-center justify-center py-16 bg-white rounded-xl border border-slate-200 shadow-sm text-center">
                <span class="text-3xl mb-2">📦</span>
                <p class="font-bold text-xs text-slate-600">Chưa có sản phẩm thành phẩm (mạch) nào!</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Vui lòng tạo sản phẩm loại "Thành phẩm" trong Danh mục kho trước.</p>
              </div>

              <!-- NO MATCHING SEARCH RESULTS STATE -->
              <div v-else-if="!filteredPipelineProducts.length" class="flex flex-col items-center justify-center py-12 bg-white rounded-xl border border-slate-200 shadow-sm text-center">
                <span class="text-2xl mb-2">🔍</span>
                <p class="font-bold text-xs text-slate-600">Không tìm thấy mạch nào khớp với từ khóa "{{ pipelineSearch }}"!</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Vui lòng thử lại với từ khóa khác.</p>
              </div>

              <!-- LIST OF CIRCUIT PIPELINES -->
              <div v-else class="flex flex-col gap-4">
                <div v-for="product in filteredPipelineProducts" :key="product.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col gap-3">
                  
                  <!-- ROW HEADER -->
                  <div class="flex justify-between items-center border-b border-slate-100 pb-2 flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                      <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-black uppercase">
                        {{ product.code }}
                      </span>
                      <h4 class="font-black text-slate-800 text-xs tracking-tight">
                        {{ product.name }}
                      </h4>
                      <span class="text-[10px] text-slate-400 font-medium">
                        (Tồn kho: <strong class="text-slate-600">{{ formatQty(product.quantity) }}</strong> cái)
                      </span>
                    </div>

                    <button
                      @click="openAddStageModal(product)"
                      class="px-2.5 py-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-[10px] font-bold rounded hover:shadow-sm flex items-center gap-1 cursor-pointer transition"
                    >
                      ➕ Thêm Khâu
                    </button>
                  </div>

                  <!-- ROW PIPELINE BODY -->
                  <div class="overflow-x-auto">
                    <div class="min-w-[800px] flex items-stretch gap-2 pb-1">
                      
                      <!-- NO STAGES EMPTY STATE -->
                      <div v-if="!product.stages || !product.stages.length" class="text-xs text-slate-400 italic py-2">
                        Chưa có công đoạn theo dõi nào cho mạch này. Hãy bấm "Thêm Khâu" để thiết lập.
                      </div>

                      <template v-else>
                        <!-- RENDER STAGES -->
                        <template v-for="(stage, idx) in product.stages" :key="stage.id">
                          
                          <!-- FLOW ARROW -->
                          <div v-if="idx > 0" class="flex flex-col justify-center items-center text-slate-350 px-0.5">
                            <span class="text-sm font-black text-slate-300">➔</span>
                          </div>

                          <!-- CARD -->
                          <div
                            class="min-w-[170px] max-w-[190px] rounded-lg border p-2.5 transition-all duration-300 relative bg-white hover:border-slate-300 hover:shadow-xs flex flex-col justify-between border-slate-200"
                          >
                            <div>
                              <!-- Header of Card -->
                              <div class="flex justify-between items-start gap-1.5 mb-1.5">
                                <h5 class="font-extrabold text-slate-800 text-[11px] tracking-tight leading-tight line-clamp-2" :title="stage.stage_name">
                                  {{ stage.stage_name }}
                                </h5>
                                
                                <span class="text-[7.5px] font-black text-slate-400 bg-slate-100 px-1 py-0.5 rounded-full">
                                  #{{ idx + 1 }}
                                </span>
                              </div>

                              <!-- Note (removed timestamp) -->
                              <div class="flex flex-col gap-0.5 mb-2">
                                <p v-if="stage.note" class="text-[8.5px] text-slate-500 italic line-clamp-1 mt-0.5" :title="stage.note">
                                  📝 {{ stage.note }}
                                </p>
                              </div>
                            </div>

                            <!-- Quantity control -->
                            <div class="mt-auto pt-1.5 border-t border-slate-100">
                              <div class="flex justify-between items-center mb-1.5">
                                <span class="text-[8px] text-slate-400 font-extrabold uppercase">SỐ LƯỢNG</span>
                                <span class="text-[11px] font-black px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">
                                  {{ stage.quantity }} cái
                                </span>
                              </div>

                              <!-- Compact Increment/Decrement Buttons -->
                              <div class="flex items-center justify-between gap-1 mb-1.5">
                                <button 
                                  @click.stop="changeStageQty(stage, -10)" 
                                  class="flex-1 py-0.5 text-[8px] bg-slate-50 hover:bg-slate-100 border border-slate-200/60 text-slate-600 font-extrabold rounded cursor-pointer transition text-center"
                                  title="Trừ 10"
                                >-10</button>
                                <button 
                                  @click.stop="changeStageQty(stage, -1)" 
                                  class="flex-1 py-0.5 text-[8px] bg-slate-50 hover:bg-slate-100 border border-slate-200/60 text-slate-600 font-extrabold rounded cursor-pointer transition text-center"
                                  title="Trừ 1"
                                >-1</button>
                                <button 
                                  @click.stop="changeStageQty(stage, 1)" 
                                  class="flex-1 py-0.5 text-[8px] bg-slate-50 hover:bg-slate-100 border border-slate-200/60 text-slate-600 font-extrabold rounded cursor-pointer transition text-center"
                                  title="Cộng 1"
                                >+1</button>
                                <button 
                                  @click.stop="changeStageQty(stage, 10)" 
                                  class="flex-1 py-0.5 text-[8px] bg-slate-50 hover:bg-slate-100 border border-slate-200/60 text-slate-600 font-extrabold rounded cursor-pointer transition text-center"
                                  title="Cộng 10"
                                >+10</button>
                              </div>

                              <!-- Action Row: Sắp xếp & Sửa/Xóa -->
                              <div class="flex items-center justify-between mt-1.5 pt-1.5 border-t border-slate-100">
                                <div class="flex gap-0.5">
                                  <button 
                                    @click.stop="moveStage(product, idx, -1)" 
                                    :disabled="idx === 0"
                                    class="px-1 py-0.5 bg-slate-50 hover:bg-slate-100 border border-slate-200/40 disabled:opacity-30 disabled:hover:bg-slate-50 text-slate-500 rounded text-[7px] font-black cursor-pointer transition"
                                    title="Sang trái"
                                  >◀</button>
                                  <button 
                                    @click.stop="moveStage(product, idx, 1)" 
                                    :disabled="idx === product.stages.length - 1"
                                    class="px-1 py-0.5 bg-slate-50 hover:bg-slate-100 border border-slate-200/40 disabled:opacity-30 disabled:hover:bg-slate-50 text-slate-500 rounded text-[7px] font-black cursor-pointer transition"
                                    title="Sang phải"
                                  >▶</button>
                                </div>

                                <div class="flex items-center gap-1.5">
                                  <button 
                                    @click.stop="openEditStageModal(stage)"
                                    class="text-[8.5px] font-black text-blue-600 hover:underline cursor-pointer"
                                  >
                                    Sửa
                                  </button>
                                  <button 
                                    @click.stop="deleteStage(stage.id)"
                                    class="text-[8.5px] font-black text-rose-500 hover:underline cursor-pointer"
                                  >
                                    Xóa
                                  </button>
                                </div>
                              </div>
                            </div>

                          </div>
                        </template>

                      </template>
                    </div>
                  </div>

                </div>
              </div>

            </div>
          </template>

          <!-- ══════════ MODAL THÊM/SỬA CÔNG ĐOẠN PIPELINE ══════════ -->
          <Modal :show="showStageModal" @close="closeStageModal" maxWidth="sm">
            <div class="p-5 bg-white rounded-2xl">
              <h3 class="text-sm font-black text-slate-800 mb-4 border-b border-slate-100 pb-2.5 flex justify-between items-center">
                <span>{{ editingStage ? '📝 Sửa Công Đoạn Theo Dõi' : '✨ Thêm Công Đoạn Theo Dõi Mới' }}</span>
                <button @click="closeStageModal" class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
              </h3>
              <div class="space-y-3.5">
                <div>
                  <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên công đoạn / Trạng thái</label>
                  <input 
                    v-model="stageForm.stage_name" 
                    type="text" 
                    class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500" 
                    placeholder="VD: PCBA chưa test, PCBA chờ sửa..." 
                  />
                </div>

                <div>
                  <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Số lượng hiện có</label>
                  <input 
                    v-model.number="stageForm.quantity" 
                    type="number" 
                    min="0"
                    class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500" 
                    placeholder="0" 
                  />
                </div>

                <div>
                  <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Ghi chú chi tiết / Lỗi phát hiện</label>
                  <textarea 
                    v-model="stageForm.note" 
                    rows="3"
                    class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500" 
                    placeholder="Nhập ghi chú lỗi hoặc lưu ý nếu có..."
                  ></textarea>
                </div>
              </div>
              
              <div class="flex justify-end gap-2 mt-5 pt-3.5 border-t border-slate-100">
                <button @click="closeStageModal" class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold text-slate-500 hover:bg-slate-50 cursor-pointer">Hủy</button>
                <button 
                  @click="saveStage" 
                  :disabled="savingStage || !stageForm.stage_name.trim()" 
                  class="px-4 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg text-xs font-bold hover:shadow-md cursor-pointer transition disabled:opacity-50"
                >
                  {{ savingStage ? 'Đang lưu...' : 'Lưu Lại' }}
                </button>
              </div>
            </div>
          </Modal>

        </div>
      </div>
    </div>

    <!-- ══════════ MODAL THÊM/SỬA SẢN PHẨM ══════════ -->
    <Modal :show="showProductModal" @close="closeProductModal" maxWidth="md">
      <div class="p-6 bg-white rounded-2xl">
        <h3 class="text-lg font-black text-slate-800 mb-5 border-b border-slate-100 pb-3 flex justify-between items-center">
          <span>{{ editingProduct ? '📝 Sửa Thông Tin Vật Tư' : '✨ Thêm Vật Tư Mới' }}</span>
          <button @click="closeProductModal" class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
        </h3>
        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tên vật tư / sản phẩm</label>
            <input v-model="productForm.name" type="text" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="VD: Điện trở 10K..." />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Mã (SKU/Code)</label>
              <input v-model="productForm.code" type="text" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="VD: RES10K..." />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Loại danh mục</label>
              <select v-model="productForm.type" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="material">Nguyên liệu</option>
                <option value="semi_finished">Bán thành phẩm</option>
                <option value="finished">Thành phẩm</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Số lượng ban đầu</label>
            <input v-model.number="productForm.quantity" type="number" step="0.001" min="0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="0" />
          </div>
        </div>
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
          <button @click="closeProductModal" class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-50 cursor-pointer">Hủy</button>
          <button @click="saveProduct" :disabled="savingProduct" class="px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl text-sm font-bold hover:shadow-md cursor-pointer">
            {{ savingProduct ? 'Đang lưu...' : 'Lưu Lại' }}
          </button>
        </div>
      </div>
    </Modal>

    <!-- ══════════ MODAL XÁC NHẬN XÓA ══════════ -->
    <Modal :show="showDeleteConfirm" @close="closeDeleteModal" maxWidth="sm">
      <div class="p-6 text-center bg-white rounded-2xl">
        <span class="text-4xl block mb-2">⚠️</span>
        <h3 class="text-lg font-bold text-slate-800 mb-2">Xác Nhận Xóa?</h3>
        <p class="text-xs text-slate-500 leading-relaxed mb-6">
          Xóa vật tư <strong class="text-slate-800">"{{ itemToDelete?.name }}"</strong> sẽ xóa luôn toàn bộ định mức BOM liên quan!
        </p>
        <div class="flex justify-center gap-3">
          <button @click="closeDeleteModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm cursor-pointer">Hủy</button>
          <button @click="confirmDeleteProduct" :disabled="deletingProduct" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-sm cursor-pointer">
            {{ deletingProduct ? 'Đang xóa...' : 'Xác Nhận Xóa' }}
          </button>
        </div>
      </div>
    </Modal>

  </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';

export default {
  components: { AuthenticatedLayout, Modal },
  data() {
    return {
      // NAVIGATION STATE
      activeSection: 'flow_board',   // 'flow_board' | 'bom_setup' | 'production'
      activeTab: 'flow_board',

      allProducts: [],
      productSearch: '',

      // BOM Setup
      selectedBomProduct: null,
      bomFormComponents: [],
      savingBom: false,

      // Production Orders
      newOrder: { product_id: '', quantity: 100 },
      productionOrders: [],
      selectedOrder: null,
      creatingOrder: false,
      executingOrder: false,

      // Batch Production State
      batchItems: [],
      calculatingBatch: false,
      batchResult: null,
      executingBatch: false,

      // Product CRUD
      showProductModal: false,
      editingProduct: null,
      savingProduct: false,
      productForm: { name: '', code: '', type: 'material', quantity: 0 },

      // Delete
      showDeleteConfirm: false,
      itemToDelete: null,
      deletingProduct: false,

      // Simplified Stage Pipeline State
      selectedPipelineProductId: null,
      pipelineProducts: [],
      pipelineStages: [],
      activePipelineStageIdx: 0,
      loadingPipeline: false,
      pipelineSearch: '',

      // Modal for Pipeline Stage
      showStageModal: false,
      editingStage: null,
      savingStage: false,
      stageForm: {
        stage_name: '',
        quantity: 0,
        color: 'blue',
        note: '',
        assigned_staff: ''
      },

      // Stage Material Form
      newMaterialForm: {
        material_name: '',
        quantity_needed: 1
      },
      addingMaterial: false,
    };
  },
  mounted() {
    if (this.$page.props.auth.user.current_warehouse_id) {
      this.initData();
    }
  },
  watch: {
    '$page.props.auth.user.current_warehouse_id': {
      handler(newId, oldId) {
        if (newId && newId !== oldId) this.initData();
      }
    }
  },
  computed: {
    filteredProductsList() {
      let list = this.allProducts;
      if (this.productSearch.trim()) {
        const q = this.productSearch.toLowerCase();
        list = list.filter(p => p.name.toLowerCase().includes(q) || (p.code && p.code.toLowerCase().includes(q)));
      }
      return list;
    },
    materials()     { return this.filteredProductsList.filter(p => p.type === 'material'); },
    semiFinished()  { return this.filteredProductsList.filter(p => p.type === 'semi_finished'); },
    finished()      { return this.filteredProductsList.filter(p => p.type === 'finished'); },
    bomProducts()   { return this.allProducts.filter(p => p.type === 'semi_finished' || p.type === 'finished'); },
    activePipelineStage() {
      return this.pipelineStages[this.activePipelineStageIdx] || null;
    },
    filteredPipelineProducts() {
      let list = this.pipelineProducts;
      if (this.pipelineSearch.trim()) {
        const q = this.pipelineSearch.toLowerCase();
        list = list.filter(p => p.name.toLowerCase().includes(q) || (p.code && p.code.toLowerCase().includes(q)));
      }
      return list;
    },
  },
  methods: {
    async initData() {
      await this.loadAllProducts();
      await this.loadProductionOrders();
      if (this.selectedBomProduct) {
        const found = this.bomProducts.find(p => p.id === this.selectedBomProduct.id);
        found ? this.selectBomProduct(found) : (this.selectedBomProduct = null);
      }
      if (this.selectedOrder) {
        const found = this.productionOrders.find(o => o.id === this.selectedOrder.id);
        found ? (this.selectedOrder = found) : (this.selectedOrder = null);
      }
      await this.loadFlowBoardData();
    },
    async loadFlowBoardData() {
      await this.loadPipelineData();
    },
    async loadPipelineData() {
      this.loadingPipeline = true;
      try {
        const r = await axios.get('/warehouse/product-stages');
        this.pipelineProducts = r.data.products || [];
      } catch (e) {
        console.error('Lỗi tải dữ liệu Pipeline:', e);
      } finally {
        this.loadingPipeline = false;
      }
    },
    openAddStageModal(product) {
      this.selectedPipelineProductId = product.id;
      this.editingStage = null;
      this.stageForm = {
        stage_name: '',
        quantity: 0,
        color: 'blue',
        note: '',
        assigned_staff: ''
      };
      this.showStageModal = true;
    },
    openEditStageModal(stage) {
      this.editingStage = stage;
      this.stageForm = {
        stage_name: stage.stage_name,
        quantity: stage.quantity,
        color: stage.color || 'blue',
        note: stage.note || '',
        assigned_staff: stage.assigned_staff || ''
      };
      this.showStageModal = true;
    },
    closeStageModal() {
      this.showStageModal = false;
      this.editingStage = null;
    },
    async saveStage() {
      if (!this.stageForm.stage_name.trim()) return;
      this.savingStage = true;
      try {
        if (this.editingStage) {
          // Edit
          await axios.put(`/warehouse/product-stages/${this.editingStage.id}`, this.stageForm);
        } else {
          // Create
          const payload = {
            product_id: this.selectedPipelineProductId,
            ...this.stageForm
          };
          await axios.post('/warehouse/product-stages', payload);
        }
        this.closeStageModal();
        await this.loadPipelineData();
      } catch (e) {
        console.error('Lỗi lưu công đoạn:', e);
        alert(e.response?.data?.message || 'Không thể lưu công đoạn!');
      } finally {
        this.savingStage = false;
      }
    },
    async deleteStage(stageId) {
      if (!confirm('Bạn có chắc chắn muốn xóa công đoạn này?')) return;
      try {
        await axios.delete(`/warehouse/product-stages/${stageId}`);
        await this.loadPipelineData();
      } catch (e) {
        console.error('Lỗi xóa công đoạn:', e);
        alert('Không thể xóa công đoạn!');
      }
    },
    async moveStage(product, idx, direction) {
      const targetIdx = idx + direction;
      if (targetIdx < 0 || targetIdx >= product.stages.length) return;
      
      // Swap order optimistically
      const stagesCopy = [...product.stages];
      const temp = stagesCopy[idx];
      stagesCopy[idx] = stagesCopy[targetIdx];
      stagesCopy[targetIdx] = temp;
      product.stages = stagesCopy;
      
      // Prepare IDs array for saving
      const stageIds = product.stages.map(s => s.id);
      try {
        await axios.put('/warehouse/product-stages/reorder', { stage_ids: stageIds });
        // Reload to sync timestamp/order values
        await this.loadPipelineData();
      } catch (e) {
        console.error('Lỗi sắp xếp thứ tự:', e);
        alert('Không thể lưu thứ tự công đoạn!');
      }
    },
    async changeStageQty(stage, delta) {
      const newQty = Math.max(0, stage.quantity + delta);
      if (newQty === stage.quantity) return;
      
      // Optimistic update
      stage.quantity = newQty;
      
      try {
        await axios.put(`/warehouse/product-stages/${stage.id}`, {
          stage_name: stage.stage_name,
          quantity: newQty,
          color: stage.color,
          note: stage.note,
          assigned_staff: stage.assigned_staff
        });
        await this.loadPipelineData();
      } catch (e) {
        console.error('Lỗi cập nhật số lượng:', e);
        alert('Không thể cập nhật số lượng!');
      }
    },
    async addStageMaterial(stageId) {
      if (!this.newMaterialForm.material_name.trim()) return;
      this.addingMaterial = true;
      try {
        await axios.post(`/warehouse/product-stages/${stageId}/materials`, this.newMaterialForm);
        this.newMaterialForm = { material_name: '', quantity_needed: 1 };
        await this.loadPipelineData(this.selectedPipelineProductId);
      } catch (e) {
        console.error('Lỗi thêm định mức linh kiện:', e);
        alert('Không thể thêm linh kiện!');
      } finally {
        this.addingMaterial = false;
      }
    },
    async deleteStageMaterial(materialId) {
      if (!confirm('Bạn có chắc chắn muốn xóa định mức linh kiện này?')) return;
      try {
        await axios.delete(`/warehouse/stage-materials/${materialId}`);
        await this.loadPipelineData(this.selectedPipelineProductId);
      } catch (e) {
        console.error('Lỗi xóa linh kiện định mức:', e);
        alert('Không thể xóa linh kiện!');
      }
    },
    toggleAllBatch() {
      const allSelected = this.batchItems.every(i => i.selected);
      this.batchItems.forEach(i => { i.selected = !allSelected; });
    },
    async calculateBatch() {
      const selected = this.batchItems.filter(i => i.selected);
      if (!selected.length) return alert('Vui lòng chọn ít nhất 1 sản phẩm!');
      
      for (const item of selected) {
        if (!item.qty || item.qty < 1) {
          return alert(`Số lượng sản xuất của ${item.name} phải >= 1!`);
        }
      }

      this.calculatingBatch = true;
      try {
        const payload = {
          items: selected.map(i => ({ product_id: i.id, quantity: i.qty }))
        };
        const r = await axios.post('/warehouse/simple-production/calculate-batch', payload);
        this.batchResult = r.data;
      } catch (e) {
        alert(e.response?.data?.message || 'Lỗi tính toán nguyên liệu!');
      } finally {
        this.calculatingBatch = false;
      }
    },
    async executeBatch() {
      const selected = this.batchItems.filter(i => i.selected);
      if (!selected.length) return;
      if (this.batchResult?.has_shortage) {
        return alert('Không thể sản xuất vì còn linh kiện thiếu hụt!');
      }

      this.executingBatch = true;
      try {
        const payload = {
          items: selected.map(i => ({ product_id: i.id, quantity: i.qty }))
        };
        const r = await axios.post('/warehouse/simple-production/execute-batch', payload);
        alert(r.data?.message || '✅ Đã sản xuất thành công!');
        this.batchResult = null;
        this.batchItems.forEach(i => { i.selected = false; });
        await this.initData();
      } catch (e) {
        alert(e.response?.data?.message || 'Lỗi sản xuất!');
      } finally {
        this.executingBatch = false;
      }
    },
    async loadAllProducts() {
      try {
        const [bomsRes, prodsRes] = await Promise.all([
          axios.get('/warehouse/simple-production/boms'),
          axios.get('/warehouse/products')
        ]);
        this.allProducts = prodsRes.data;
        this.allProducts.forEach(prod => {
          const config = bomsRes.data.find(b => b.id === prod.id);
          prod.bom_components = config ? (config.bom_components || []) : [];
        });
        
        // Initialize batchItems from bomProducts
        this.batchItems = this.bomProducts.map(p => ({
          id: p.id,
          name: p.name,
          code: p.code,
          qty: 100,
          selected: false,
          has_bom: p.bom_components && p.bom_components.length > 0
        }));
      } catch (e) { console.error(e); }
    },
    async loadProductionOrders() {
      try {
        const r = await axios.get('/warehouse/simple-production/orders');
        this.productionOrders = r.data;
      } catch (e) { console.error(e); }
    },

    // PRODUCT CRUD
    openAddProductModal() {
      this.editingProduct = null;
      this.productForm = { name: '', code: '', type: 'material', quantity: 0 };
      this.showProductModal = true;
    },
    openEditProductModal(item) {
      this.editingProduct = item;
      this.productForm = { name: item.name, code: item.code || '', type: item.type || 'material', quantity: item.quantity || 0 };
      this.showProductModal = true;
    },
    closeProductModal() { this.showProductModal = false; this.editingProduct = null; },
    async saveProduct() {
      if (!this.productForm.name.trim()) return alert('Vui lòng nhập tên vật tư!');
      if (!this.productForm.code.trim()) return alert('Vui lòng nhập mã vật tư (Code)!');
      this.savingProduct = true;
      try {
        const payload = {
          name: this.productForm.name.trim(),
          code: this.productForm.code.trim().toUpperCase(),
          type: this.productForm.type,
          quantity: this.productForm.quantity || 0,
          locations: '[]'
        };
        if (this.editingProduct) {
          payload._method = 'PUT';
          await axios.post(`/warehouse/products/${this.editingProduct.id}`, payload);
        } else {
          await axios.post('/warehouse/products', payload);
        }
        await this.initData();
        this.closeProductModal();
      } catch (e) {
        alert(e.response?.data?.message || 'Lỗi khi lưu vật tư!');
      } finally { this.savingProduct = false; }
    },
    doDeleteProduct(item) { this.itemToDelete = item; this.showDeleteConfirm = true; },
    closeDeleteModal() { this.showDeleteConfirm = false; this.itemToDelete = null; },
    async confirmDeleteProduct() {
      if (!this.itemToDelete) return;
      this.deletingProduct = true;
      try {
        await axios.delete(`/warehouse/products/${this.itemToDelete.id}`);
        await this.initData();
        this.closeDeleteModal();
      } catch (e) { alert('Lỗi không thể xóa!'); }
      finally { this.deletingProduct = false; }
    },

    // BOM CONFIG
    selectBomProduct(p) {
      this.selectedBomProduct = p;
      this.bomFormComponents = (p.bom_components || []).map(c => ({
        component_id: c.pivot?.component_id || c.id,
        quantity: c.pivot?.quantity || 1
      }));
    },
    addBomFormItem() { this.bomFormComponents.push({ component_id: '', quantity: 1 }); },
    removeBomFormItem(i) { this.bomFormComponents.splice(i, 1); },
    async saveBomFormula() {
      if (!this.selectedBomProduct) return;
      const valid = this.bomFormComponents.filter(c => c.component_id && c.quantity > 0);
      this.savingBom = true;
      try {
        await axios.post('/warehouse/simple-production/boms', {
          product_id: this.selectedBomProduct.id,
          components: valid
        });
        await this.initData();
        alert('✅ Lưu công thức BOM thành công!');
      } catch (e) { alert('Lỗi: ' + (e.response?.data?.message || 'Không thể lưu!')); }
      finally { this.savingBom = false; }
    },

    // PRODUCTION ORDERS
    selectOrder(order) { this.selectedOrder = order; },
    async createProductionOrder() {
      if (!this.newOrder.product_id) return alert('Vui lòng chọn sản phẩm!');
      if (!this.newOrder.quantity || this.newOrder.quantity < 1) return alert('Số lượng phải >= 1!');
      this.creatingOrder = true;
      try {
        const r = await axios.post('/warehouse/simple-production/orders', {
          product_id: this.newOrder.product_id,
          quantity: this.newOrder.quantity
        });
        await this.initData();
        if (r.data?.order) {
          const fresh = this.productionOrders.find(o => o.id === r.data.order.id);
          if (fresh) this.selectedOrder = fresh;
        }
        this.newOrder = { product_id: '', quantity: 100 };
      } catch (e) { alert('Lỗi tạo lệnh!'); }
      finally { this.creatingOrder = false; }
    },
    async executeOrder(id) {
      this.executingOrder = true;
      try {
        const r = await axios.post(`/warehouse/simple-production/orders/${id}/execute`);
        await this.initData();
        alert(r.data?.message || '✅ Sản xuất hoàn tất, kho đã cập nhật!');
      } catch (e) { alert(e.response?.data?.message || 'Lỗi sản xuất!'); }
      finally { this.executingOrder = false; }
    },
    async cancelOrder(id) {
      if (!confirm('Xác nhận hủy lệnh sản xuất này?')) return;
      try {
        await axios.post(`/warehouse/simple-production/orders/${id}/cancel`);
        await this.initData();
      } catch (e) { alert('Lỗi hủy lệnh!'); }
    },

    formatQty(val) { return Number(val) % 1 === 0 ? Number(val) : Number(val).toFixed(2); },
    formatDate(str) {
      if (!str) return '';
      const d = new Date(str);
      return d.toLocaleDateString('vi-VN') + ' ' + d.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
    }
  }
};
</script>

<style scoped>
/* ── LAYOUT ─────────────────────────────── */
.prod-sidebar {
  width: 240px;
  min-width: 240px;
  min-height: calc(100vh - 65px);
  background: #fff;
  border-right: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
  box-shadow: 2px 0 12px rgba(0,0,0,0.04);
  padding: 16px 0 0 0;
  position: sticky;
  top: 0;
  height: calc(100vh - 65px);
  overflow-y: auto;
}

.prod-main-content {
  flex: 1;
  min-width: 0;
  overflow-y: auto;
}

/* ── SIDEBAR BRAND ───────────────────────── */
.prod-sidebar-brand {
  padding: 4px 20px 16px 20px;
  border-bottom: 1px solid #f1f5f9;
  margin-bottom: 8px;
}

/* ── NAV GROUP ───────────────────────────── */
.prod-nav-group {
  margin: 2px 8px;
  border-radius: 14px;
  overflow: hidden;
  transition: all 0.2s;
  cursor: pointer;
}
.prod-nav-group.active {
  background: #f8faff;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.08);
}
.prod-nav-group:not(.active):hover {
  background: #f8fafc;
}

.prod-nav-group-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 11px 14px;
  border-radius: 12px;
  transition: all 0.2s;
  position: relative;
}
.prod-nav-group-header.active {
  background: linear-gradient(135deg, #eff6ff, #eef2ff);
  border: 1px solid #c7d2fe;
}

.prod-nav-icon {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.2s;
}

/* ── SECTION LABEL (không click được) ───────────────────── */
.prod-section-label {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 14px 18px 6px 18px;
  font-size: 9.5px;
  font-weight: 900;
  color: #94a3b8;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  user-select: none;
}

/* ── FLAT NAV ITEM ───────────────────────── */
.prod-nav-flat-item {
  display: flex;
  align-items: center;
  gap: 10px;
  width: 100%;
  padding: 9px 12px;
  margin: 1px 8px;
  width: calc(100% - 16px);
  border-radius: 12px;
  border: 1px solid transparent;
  background: transparent;
  cursor: pointer;
  text-align: left;
  font-size: 13px;
  font-weight: 700;
  color: #64748b;
  transition: all 0.18s ease;
}
.prod-nav-flat-item:hover {
  background: #f8fafc;
  color: #334155;
  border-color: #e2e8f0;
}
.prod-nav-flat-item.active-blue {
  background: linear-gradient(135deg, #eff6ff, #eef2ff);
  color: #1d4ed8;
  border-color: #c7d2fe;
  box-shadow: 0 2px 8px rgba(59,130,246,0.10);
}
.prod-nav-flat-item.active-green {
  background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
  color: #065f46;
  border-color: #a7f3d0;
  box-shadow: 0 2px 8px rgba(16,185,129,0.10);
}
.prod-nav-flat-item.active-amber {
  background: linear-gradient(135deg, #fffbeb, #fef3c7);
  color: #b45309;
  border-color: #fde68a;
  box-shadow: 0 2px 8px rgba(245,158,11,0.10);
}

.prod-flat-icon {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.18s;
}

.prod-nav-active-dot {
  width: 7px;
  height: 7px;
  background: #3b82f6;
  border-radius: 50%;
  flex-shrink: 0;
  animation: pulse-dot 1.8s ease-in-out infinite;
}

/* ── SIDEBAR DIVIDER ─────────────────────── */
.prod-sidebar-divider {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 16px 6px 16px;
  font-size: 9px;
  font-weight: 900;
  color: #cbd5e1;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}
.prod-sidebar-divider::before,
.prod-sidebar-divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: #e2e8f0;
}

/* ── ANIMATIONS ──────────────────────────── */
@keyframes pulse-dot {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(0.75); }
}

/* ── SCROLLBAR ───────────────────────────── */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
