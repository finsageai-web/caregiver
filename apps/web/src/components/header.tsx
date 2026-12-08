import Link from "next/link";
import { Suspense } from "react";
import type { Locale } from "@/i18n/config";
import type { Dictionary } from "@/i18n/dictionaries";
import { LanguageSwitch, LanguageSwitchFallback } from "./language-switch";

export function Header({ lang, dict }: { lang: Locale; dict: Dictionary }) {
  return (
    <header className="border-b border-stone-200 bg-white">
      <div className="mx-auto flex max-w-5xl items-center gap-6 px-4 py-4">
        <Link href={`/${lang}`} className="text-lg font-semibold tracking-tight text-brand-700">
          CareGiver
        </Link>
        <nav className="flex flex-1 items-center gap-5 text-sm text-stone-600">
          <Link href={`/${lang}/courses`} className="hover:text-stone-900">
            {dict.nav.courses}
          </Link>
          <Link href={`/${lang}/verify`} className="hover:text-stone-900">
            {dict.nav.verify}
          </Link>
        </nav>
        <Suspense fallback={<LanguageSwitchFallback lang={lang} label={dict.nav.language} />}>
          <LanguageSwitch lang={lang} label={dict.nav.language} />
        </Suspense>
      </div>
    </header>
  );
}
