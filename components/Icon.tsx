const P: Record<string, string> = {
  search: "M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4",
  cart: "M3 4h2l2.4 11h10.8L21 7H6.2M9 19.5h.01M17 19.5h.01",
  user: "M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 21c1-4 4.5-6 8-6s7 2 8 6",
  menu: "M4 6h16M4 12h16M4 18h16",
  chev: "M9 6l6 6-6 6",
  home: "M3 11l9-7 9 7v10h-6v-6H9v6H3z",
  chat: "M4 20l1.3-3.9A8 8 0 1 1 8 19z",
};
/** Ícones de interface (navegação). Nada de ilustrações decorativas. */
export function Icon({ name, size = 20 }: { name: keyof typeof P | string; size?: number }) {
  return (
    <svg className="ic" width={size} height={size} viewBox="0 0 24 24" aria-hidden="true">
      <path d={P[name]} />
    </svg>
  );
}
