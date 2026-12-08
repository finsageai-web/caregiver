import "server-only";
import { cacheLife } from "next/cache";
import type { Locale } from "@/i18n/config";
import { getCourse } from "./api";

/**
 * Course pages change rarely, so keep each one for a few minutes instead of calling the
 * API on every visit. Certificate checks are never cached: a revocation must show at once.
 */
export async function getCachedCourse(slug: string, locale: Locale) {
  "use cache";
  cacheLife("minutes");
  return getCourse(slug, locale);
}
