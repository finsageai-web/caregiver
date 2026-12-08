export function Notice({ children, tone = "neutral" }: { children: React.ReactNode; tone?: "neutral" | "error" }) {
  const styles =
    tone === "error"
      ? "border-red-200 bg-red-50 text-red-800"
      : "border-stone-200 bg-white text-stone-600";
  return <p className={`rounded-lg border px-4 py-3 text-sm ${styles}`}>{children}</p>;
}
