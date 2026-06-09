import { create } from 'zustand';
import { persist } from 'zustand/middleware';

interface UserState {
  selectedUserId: number | null;
  setUser: (id: number | null) => void;
  clearUser: () => void;
}

export const useUserStore = create<UserState>()(
  persist(
    (set) => ({
      selectedUserId: null,
      setUser: (id) => set({ selectedUserId: id }),
      clearUser: () => set({ selectedUserId: null }),
    }),
    { name: 'oneshop.user' },
  ),
);
