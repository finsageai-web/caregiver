export function Notice({ children, tone = "neutral" }: { children: React.ReactNode; tone?: "neutral" | "error" }) {
  const styles = tone === "error" ? "border-red-200 bg-red-50 text-red-800" : "border-stone-200 bg-white text-stone-600";
  return (
    <p role={tone === "error" ? "alert" : "status"} className={`rounded-xl border px-5 py-4 ${styles}`}>
      {children}
    </p>
  );
}
