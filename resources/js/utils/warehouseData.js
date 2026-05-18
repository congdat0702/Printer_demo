// Warehouse Locator - Static data (cấu trúc vị trí kho mới)

// Cây vị trí kho: Tầng -> Kệ -> Ngăn
export const LOCATION_TREE = [
  {
    id: 'T1',
    name: 'Tầng 1',
    shelves: [
      { id: 'LEFT', name: 'Kệ trái', hasCompartments: true, compartments: 5 },
      { id: 'RIGHT', name: 'Kệ phải', hasCompartments: true, compartments: 5 },
      { id: 'DOOR', name: 'Cửa ra vô', hasCompartments: true, compartments: 5 },
      { id: 'WINDOW', name: 'Cửa sổ', hasCompartments: true, compartments: 5 },
      { id: 'FLOOR', name: 'Dưới đất', hasCompartments: false, compartments: 0 },
    ],
  },
  {
    id: 'CT1',
    name: 'Cầu thang 1',
    shelves: [],
  },
  {
    id: 'T2',
    name: 'Tầng 2',
    shelves: [
      { id: 'LEFT', name: 'Kệ trái', hasCompartments: true, compartments: 5 },
      { id: 'RIGHT', name: 'Kệ phải', hasCompartments: true, compartments: 5 },
      { id: 'DOOR', name: 'Cửa ra vô', hasCompartments: true, compartments: 5 },
      { id: 'WINDOW', name: 'Cửa sổ', hasCompartments: true, compartments: 5 },
      { id: 'MIDDLE', name: 'Kệ giữa', hasCompartments: true, compartments: 5 },
    ],
  },
  {
    id: 'CT2',
    name: 'Cầu thang 2',
    shelves: [],
  },
  {
    id: 'ST',
    name: 'Sân thượng',
    shelves: [],
  },
  {
    id: 'CT3',
    name: 'Cầu thang 3',
    shelves: [
      { id: 'LEFT', name: 'Kệ trái', hasCompartments: true, compartments: 5 },
      { id: 'RIGHT', name: 'Kệ phải', hasCompartments: true, compartments: 5 },
      { id: 'DOOR', name: 'Cửa ra vô', hasCompartments: true, compartments: 5 },
      { id: 'WINDOW', name: 'Cửa sổ', hasCompartments: true, compartments: 5 },
      { id: 'FLOOR', name: 'Dưới đất', hasCompartments: false, compartments: 0 },
    ],
  },
  {
    id: 'GT3',
    name: 'Gác Trỏ 3',
    shelves: [],
  },
];

// Helper: Lấy tên tầng từ zone ID
export function getZoneName(zoneId) {
  const z = LOCATION_TREE.find(z => z.id === zoneId);
  return z ? z.name : zoneId;
}

// Helper: Lấy tên kệ từ shelf ID
export function getShelfName(shelfId) {
  const map = {
    LEFT: 'Kệ trái',
    RIGHT: 'Kệ phải',
    DOOR: 'Cửa ra vô',
    WINDOW: 'Cửa sổ',
    FLOOR: 'Dưới đất',
    MIDDLE: 'Kệ giữa',
  };
  return map[shelfId] || shelfId;
}

// Helper: Format địa chỉ đầy đủ
export function formatAddress(loc) {
  const zone = getZoneName(loc.zone);
  const shelf = getShelfName(loc.shelf);
  if (!loc.compartment || loc.compartment === 0) {
    return `${zone} › ${shelf}`;
  }
  return `${zone} › ${shelf} › Ngăn ${loc.compartment}`;
}

// Legacy exports (để không break các phần khác nếu có import)
export const ZONES = {};
export const SHELVES = {};