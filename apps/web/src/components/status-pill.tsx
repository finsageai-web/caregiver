export function StatusPill({ children, tone = "neutral" }: { children: React.ReactNode; tone?: "primary" | "neutral" | "closed" }) {
  const styles = {
    primary: "bg-brand-700 text-white",
    neutral: "bg-stone-100 text-stone-700",
    closed: "bg-red-50 text-red-800 ring-1 ring-red-200",
  };
  return <span className={`shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold ${styles[tone]}`}>{children}</span>;
}
