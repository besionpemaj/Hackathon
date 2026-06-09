import { create } from 'zustand';

interface CompareState {
  ids: number[];
  toggle: (id: number) => void;
  set: (ids: number[]) => void;
  clear: () => void;
}

export const useCompareStore = create<CompareState>((set, get) => ({
  ids: [],
  toggle: (id) => {
    const cur = get().ids;
    if (cur.includes(id)) {
      set({ ids: cur.filter((x) => x !== id) });
    } else if (cur.length < 3) {
      set({ ids: [...cur, id] });
    }
  },
  set: (ids) => set({ ids: ids.slice(0, 3) }),
  clear: () => set({ ids: [] }),
}));
