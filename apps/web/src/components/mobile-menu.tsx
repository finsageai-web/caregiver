"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useId, useState } from "react";
import { Icon } from "./ui/icon";

export function MobileMenu({
  items,
  openLabel,
  closeLabel,
  navLabel,
}: {
  items: { href: string; label: string }[];
  openLabel: string;
  closeLabel: string;
  navLabel: string;
}) {
  const pathname = usePathname();
  // The menu is open only on the page where it was opened, so navigating closes it.
  const [openOn, setOpenOn] = useState<string | null>(null);
  const open = openOn !== null && openOn === pathname;
  const setOpen = (value: boolean) => setOpenOn(value ? pathname : null);
  const id = useId();
  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => e.key === "Escape" && setOpenOn(null);
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, [open]);

  return (
    <div className="lg:hidden">
      <button
        type="button"
        aria-expanded={open}
        aria-controls={id}
        onClick={() => setOpen(!open)}
        className="flex h-11 w-11 items-center justify-center rounded-lg text-stone-800 hover:bg-stone-100"
      >
        <Icon name={open ? "close" : "menu"} className="h-6 w-6" />
        <span className="sr-only">{open ? closeLabel : openLabel}</span>
      </button>
      <nav
        id={id}
        aria-label={navLabel}
        hidden={!open}
        className="absolute inset-x-0 top-16 border-b border-stone-200 bg-white px-5 pb-6 pt-2 shadow-lg"
      >
        <ul className="space-y-1">
          {items.map((item) => (
            <li key={item.href}>
              <Link
                href={item.href}
                onClick={() => setOpen(false)}
                aria-current={pathname === item.href ? "page" : undefined}
                className="flex min-h-12 items-center rounded-lg px-3 text-lg font-medium text-stone-800 hover:bg-stone-100 aria-[current=page]:bg-brand-50 aria-[current=page]:text-brand-800"
              >
                {item.label}
              </Link>
            </li>
          ))}
        </ul>
      </nav>
    </div>
  );
}

/** Shown while the URL is not known yet (prerendering); replaced as soon as the page hydrates. */
export function MobileMenuFallback({ label }: { label: string }) {
  return (
    <div className="lg:hidden">
      <button type="button" aria-expanded={false} className="flex h-11 w-11 items-center justify-center rounded-lg text-stone-800">
        <Icon name="menu" className="h-6 w-6" />
        <span className="sr-only">{label}</span>
      </button>
    </div>
  );
}
