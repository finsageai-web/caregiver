import type { Metadata } from "next";
import type { Locale } from "@/i18n/config";
import { site } from "./site";

/** Title, description, canonical URL and language alternates for one public page. */
export function pageMetadata(lang: Locale, path: string, title: string | undefined, description: string): Metadata {
  return {
    ...(title ? { title } : {}),
    description,
    alternates: {
      canonical: `/${lang}${path}`,
      languages: { bn: `/bn${path}`, en: `/en${path}`, "x-default": `/bn${path}` },
    },
    openGraph: {
      type: "website",
      siteName: site.name,
      locale: lang === "bn" ? "bn_BD" : "en_US",
      url: `/${lang}${path}`,
      title: title ?? site.name,
      description,
    },
  };
}
