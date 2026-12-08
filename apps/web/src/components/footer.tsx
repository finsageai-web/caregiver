import Link from "next/link";
import type { Locale } from "@/i18n/config";
import type { Dictionary } from "@/i18n/dictionaries";
import { site } from "@/lib/site";
import { Logo } from "./logo";

export function Footer({ lang, dict }: { lang: Locale; dict: Dictionary }) {
  const f = dict.footer;
  const columns = [
    {
      title: f.forCaregivers,
      links: [
        { href: `/${lang}/caregivers`, label: dict.nav.caregivers },
        { href: `/${lang}/courses`, label: dict.nav.courses },
      ],
    },
    {
      title: f.forHiring,
      links: [
        { href: `/${lang}/employers`, label: dict.nav.employers },
        { href: `/${lang}/home-care`, label: dict.nav.homeCare },
        { href: `/${lang}/verify`, label: dict.nav.verify },
      ],
    },
    {
      title: f.company,
      links: [
        { href: `/${lang}/about`, label: dict.nav.about },
        { href: `/${lang}/contact`, label: dict.nav.contact },
      ],
    },
  ];

  return (
    <footer className="bg-brand-950 text-brand-100">
      <div className="mx-auto max-w-6xl px-5 py-14 sm:px-8">
        <div className="grid gap-10 md:grid-cols-[1.4fr_repeat(3,1fr)]">
          <div className="max-w-sm">
            <Logo invert />
            <p className="mt-4 leading-relaxed">{f.tagline}</p>
          </div>
          {columns.map((col) => (
            <nav key={col.title} aria-label={col.title}>
              <h2 className="text-sm font-semibold uppercase tracking-wider text-white">{col.title}</h2>
              <ul className="mt-4 space-y-1">
                {col.links.map((link) => (
                  <li key={link.href}>
                    <Link href={link.href} className="inline-flex min-h-10 items-center hover:text-white hover:underline">
                      {link.label}
                    </Link>
                  </li>
                ))}
              </ul>
            </nav>
          ))}
        </div>
        <div className="mt-12 border-t border-brand-800 pt-6 text-sm leading-relaxed text-brand-200">
          <p>{site.recruitingLicence ? `${f.licence} ${site.recruitingLicence}` : f.licencePending}</p>
          <p className="mt-2">
            © {f.year} {site.name}. {f.rights}
          </p>
        </div>
      </div>
    </footer>
  );
}
