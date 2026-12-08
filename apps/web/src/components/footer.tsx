import type { Dictionary } from "@/i18n/dictionaries";

export function Footer({ dict }: { dict: Dictionary }) {
  return (
    <footer className="border-t border-stone-200 bg-white">
      <div className="mx-auto max-w-5xl px-4 py-6 text-sm text-stone-500">
        <span className="font-medium text-stone-700">{dict.footer.rights}</span> · {dict.footer.tagline}
      </div>
    </footer>
  );
}
