/** Wordmark with a simple mark: two hands forming a heart, drawn in SVG. */
export function Logo({ invert = false }: { invert?: boolean }) {
  return (
    <span className="flex items-center gap-2.5">
      <svg viewBox="0 0 32 32" aria-hidden="true" className="h-8 w-8">
        <rect width="32" height="32" rx="9" fill={invert ? "#ffffff" : "#115e59"} />
        <path
          d="M16 24s-7.5-4.4-7.5-9.6A3.9 3.9 0 0116 12.2a3.9 3.9 0 017.5 2.2C23.5 19.6 16 24 16 24z"
          fill={invert ? "#115e59" : "#ffffff"}
        />
        <path d="M12.5 15.5l2.3 2.3 4.7-4.8" stroke={invert ? "#ffffff" : "#115e59"} strokeWidth="1.9" fill="none" strokeLinecap="round" strokeLinejoin="round" />
      </svg>
      <span className={`text-lg font-semibold tracking-tight ${invert ? "text-white" : "text-stone-900"}`}>CareGiver</span>
    </span>
  );
}
