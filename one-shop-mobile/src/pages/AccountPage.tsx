import { useEffect, useState } from 'react';
import { Check, ChevronRight, LogOut, Sparkles, User as UserIcon, X } from 'lucide-react';
import type { DemoUser } from '../types';
import { fetchDemoUsers } from '../lib/api';
import { useUserStore } from '../stores/userStore';

export default function AccountPage() {
  const selectedUserId = useUserStore((s) => s.selectedUserId);
  const setUser = useUserStore((s) => s.setUser);
  const clearUser = useUserStore((s) => s.clearUser);
  const [users, setUsers] = useState<DemoUser[]>([]);
  const [showPicker, setShowPicker] = useState(false);

  useEffect(() => {
    fetchDemoUsers().then(setUsers).catch(console.error);
  }, []);

  const active = users.find((u) => u.id === selectedUserId);

  return (
    <div className="px-4 py-4 space-y-4">
      <h1 className="font-display font-extrabold text-2xl">Llogaria</h1>

      {active ? (
        <div className="card p-5">
          <div className="flex items-center gap-3">
            <div className="w-14 h-14 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold text-lg">
              {active.name.charAt(0)}
            </div>
            <div className="flex-1">
              <p className="font-display font-bold text-lg leading-tight">{active.name}</p>
              <div className="flex items-center gap-2 mt-1">
                <span className={`pill ${active.plan_type === 'postpaid' ? 'bg-primary-light text-primary' : 'bg-ink/5 text-ink-soft'}`}>
                  {active.plan_type === 'postpaid' ? 'Postpaid' : 'Prepaid'}
                </span>
                <span className="text-[11px] text-ink-soft">{active.loyalty_months} muaj besnikeri</span>
              </div>
            </div>
          </div>
          <div className="flex gap-2 mt-4">
            <button onClick={() => setShowPicker(true)} className="btn-secondary flex-1">
              Ndrysho perdoruesin
            </button>
          </div>
        </div>
      ) : (
        <div className="card p-5 text-center">
          <div className="w-14 h-14 mx-auto rounded-full bg-primary-light text-primary flex items-center justify-center mb-3">
            <UserIcon size={22} />
          </div>
          <p className="font-display font-bold">Asnje perdorues i zgjedhur</p>
          <p className="text-ink-soft text-sm mt-1 mb-4">Zgjidh nje perdorues demo per te pare cmimet personale.</p>
          <button onClick={() => setShowPicker(true)} className="btn-primary w-full">Zgjidh perdorues</button>
        </div>
      )}

      {active?.plan_type === 'prepaid' && (
        <div className="card p-4 bg-gradient-to-br from-primary to-primary-dark text-white">
          <div className="flex items-center gap-2 mb-2">
            <Sparkles size={16} />
            <p className="font-display font-bold text-sm">Kalo ne Postpaid</p>
          </div>
          <p className="text-xs text-white/80">Postpaid sjell me shume zbritje dhe oferta ekskluzive.</p>
        </div>
      )}

      {showPicker && (
        <UserPicker
          users={users}
          activeId={selectedUserId}
          onClose={() => setShowPicker(false)}
          onPick={(id) => {
            setUser(id);
            setShowPicker(false);
          }}
          onClear={() => {
            clearUser();
            setShowPicker(false);
          }}
        />
      )}
    </div>
  );
}

function UserPicker({
  users,
  activeId,
  onPick,
  onClear,
  onClose,
}: {
  users: DemoUser[];
  activeId: number | null;
  onPick: (id: number) => void;
  onClear: () => void;
  onClose: () => void;
}) {
  return (
    <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/40">
      <div className="w-full max-w-[440px] bg-white rounded-t-3xl p-5 max-h-[80vh] overflow-y-auto">
        <div className="flex items-center justify-between mb-4">
          <h2 className="font-display font-bold text-lg">Zgjidh perdorues</h2>
          <button onClick={onClose} className="w-9 h-9 rounded-full bg-primary-light text-primary flex items-center justify-center">
            <X size={16} />
          </button>
        </div>
        <div className="space-y-2">
          {users.map((u) => {
            const active = u.id === activeId;
            return (
              <button
                key={u.id}
                onClick={() => onPick(u.id)}
                className={`w-full card p-3 flex items-center gap-3 text-left ${active ? 'ring-2 ring-primary' : ''}`}
              >
                <div className="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold">
                  {u.name.charAt(0)}
                </div>
                <div className="flex-1">
                  <p className="font-semibold text-sm leading-tight">{u.name}</p>
                  <p className="text-[11px] text-ink-soft">
                    {u.plan_type === 'postpaid' ? 'Postpaid' : 'Prepaid'} - {u.loyalty_months} muaj
                  </p>
                </div>
                {active ? <Check size={16} className="text-primary" /> : <ChevronRight size={16} className="text-ink-soft" />}
              </button>
            );
          })}
        </div>
        {activeId !== null && (
          <button onClick={onClear} className="w-full mt-4 flex items-center justify-center gap-2 text-red-500 text-sm font-semibold py-3">
            <LogOut size={16} /> Hiq perdoruesin
          </button>
        )}
      </div>
    </div>
  );
}
