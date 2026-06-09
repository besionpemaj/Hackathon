export function fmtPrice(value: number): string {
  return `${value.toLocaleString('sq-AL', { maximumFractionDigits: 0 })} L`;
}

export function fmtPercent(value: number): string {
  return `-${Math.round(value)}%`;
}

/**
 * Friendly Albanian label for a spec key.
 * Renames legacy keys (ruajtja→Hapesira) and capitalises the first letter
 * of everything else, so "ram" → "Ram", "pesha" → "Pesha", etc.
 */
const SPEC_LABEL_OVERRIDES: Record<string, string> = {
  ruajtja: 'Hapesira',
  ram: 'RAM',
};

export function specLabel(key: string): string {
  const k = key.toLowerCase();
  if (SPEC_LABEL_OVERRIDES[k]) return SPEC_LABEL_OVERRIDES[k];
  if (!k) return '';
  return k.charAt(0).toUpperCase() + k.slice(1);
}
