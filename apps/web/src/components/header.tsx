import Link from "next/link";
import { Suspense } from "react";
import type { Locale } from "@/i18n/config";
import type { Dictionary } from "@/i18n/dictionaries";
import { LanguageSwitch, LanguageSwitchFallback } from "./language-switch";
import { Logo } from "./logo";
import { MobileMenu, MobileMenuFallback } from "./mobile-menu";

export function navItems(lang: Locale, dict: Dictionary) {
  return [
    { href: `/${lang}/caregivers`, label: dict.nav.caregivers },
    { href: `/${lang}/employers`, label: dict.nav.employers },
    { href: `/${lang}/home-care`, label: dict.nav.homeCare },
    { href: `/${lang}/courses`, label: dict.nav.courses },
    { href: `/${lang}/verify`, label: dict.nav.verify },
    { href: `/${lang}/about`, label: dict.nav.about },
  ];
}

export function Header({ lang, dict }: { lang: Locale; dict: Dictionary }) {
  const items = navItems(lang, dict);
  return (
    <header className="sticky top-0 z-40 border-b border-stone-200/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/85">
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white"
      >
        {dict.nav.skip}
      </a>
      <div className="mx-auto flex h-16 max-w-6xl items-center gap-6 px-5 sm:px-8">
        <Link href={`/${lang}`} className="shrink-0" aria-label={`CareGiver, ${dict.nav.home}`}>
          <Logo />
        </Link>
        <nav aria-label={dict.nav.main} className="hidden flex-1 items-center gap-1 lg:flex">
          {items.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="rounded-lg px-3 py-2 text-[15px] font-medium text-stone-700 hover:bg-stone-100 hover:text-stone-950"
            >
              {item.label}
            </Link>
          ))}
        </nav>
        <div className="ml-auto flex items-center gap-2">
          <Suspense fallback={<LanguageSwitchFallback lang={lang} label={dict.nav.language} />}>
            <LanguageSwitch lang={lang} label={dict.nav.language} />
          </Suspense>
          <Link
            href={`/${lang}/contact`}
            className="hidden min-h-10 items-center rounded-lg bg-brand-700 px-4 text-[15px] font-semibold text-white hover:bg-brand-800 sm:inline-flex"
          >
            {dict.nav.contact}
          </Link>
          <Suspense fallback={<MobileMenuFallback label={dict.nav.menu} />}>
            <MobileMenu
              items={[...items, { href: `/${lang}/contact`, label: dict.nav.contact }]}
              openLabel={dict.nav.menu}
              closeLabel={dict.nav.close}
              navLabel={dict.nav.main}
            />
          </Suspense>
        </div>
      </div>
    </header>
  );
}
