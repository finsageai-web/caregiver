"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import type { Locale } from "@/i18n/config";

/** Same page in the other language. */
export function LanguageSwitch({ lang, label }: { lang: Locale; label: string }) {
  const pathname = usePathname() ?? `/${lang}`;
  const other: Locale = lang === "bn" ? "en" : "bn";
  const href = pathname.replace(/^\/(bn|en)(?=\/|$)/, `/${other}`);

  return <SwitchLink href={href} other={other} label={label} />;
}

/** Before the URL is known (prerendering), link to the other language's home page. */
export function LanguageSwitchFallback({ lang, label }: { lang: Locale; label: string }) {
  const other: Locale = lang === "bn" ? "en" : "bn";
  return <SwitchLink href={`/${other}`} other={other} label={label} />;
}

function SwitchLink({ href, other, label }: { href: string; other: Locale; label: string }) {
  return (
    <Link
      href={href}
      hrefLang={other}
      lang={other}
      className="inline-flex min-h-10 items-center rounded-lg border border-stone-300 px-3 text-[15px] font-medium text-stone-800 hover:border-stone-500"
    >
      {label}
    </Link>
  );
}
