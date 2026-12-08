import type { Locale } from "@/i18n/config";

/** Mirrors backend/app/Http/Resources/*. See docs/api.md. */
export type CourseLevel = "foundation" | "specialised" | "overseas_ready";

export interface CourseSummary {
  slug: string;
  title: string;
  description: string | null;
  level: CourseLevel;
  fee: { amount: number; currency: string };
  duration_hours: number | null;
  requires_practical: boolean;
  certificate_validity_months: number | null;
}

export interface CourseDetail extends CourseSummary {
  modules: {
    id: number;
    title: string;
    lessons: { id: number; title: string; type: "video" | "pdf" | "text"; duration_minutes: number | null }[];
  }[];
  assessments: { id: number; title: string; type: "quiz" | "practical"; pass_mark: number; question_count: number }[];
  upcoming_batches?: { id: number; name: string; venue: string | null; district: string | null; starts_at: string; seats_left: number }[];
}

export interface CertificateCheck {
  code: string;
  status: "valid" | "expired" | "revoked";
  holder_name: string | null;
  course: string;
  level: CourseLevel;
  issued_at: string;
  expires_at: string | null;
}

export class ApiError extends Error {
  constructor(public status: number, message: string) {
    super(message);
  }
}

export function apiBaseUrl(): string {
  return (process.env.API_URL ?? "http://localhost:8000").replace(/\/$/, "") + "/api/v1";
}

async function get<T>(path: string, locale: Locale, fetcher: typeof fetch = fetch): Promise<T> {
  const res = await fetcher(apiBaseUrl() + path, {
    headers: { Accept: "application/json", "Accept-Language": locale },
    cache: "no-store",
  });
  if (!res.ok) throw new ApiError(res.status, `GET ${path} failed with ${res.status}`);
  return (await res.json()) as T;
}

export async function listCourses(locale: Locale, fetcher?: typeof fetch): Promise<CourseSummary[]> {
  const body = await get<{ data: CourseSummary[] }>("/courses", locale, fetcher);
  return body.data;
}

/** Returns null when the course does not exist or is unpublished. */
export async function getCourse(slug: string, locale: Locale, fetcher?: typeof fetch): Promise<CourseDetail | null> {
  try {
    const body = await get<{ data: CourseDetail }>(`/courses/${encodeURIComponent(slug)}`, locale, fetcher);
    return body.data;
  } catch (e) {
    if (e instanceof ApiError && e.status === 404) return null;
    throw e;
  }
}

/** Returns null when no certificate has this code. */
export async function verifyCertificate(code: string, locale: Locale, fetcher?: typeof fetch): Promise<CertificateCheck | null> {
  try {
    const body = await get<{ data: CertificateCheck }>(`/certificates/verify/${encodeURIComponent(code)}`, locale, fetcher);
    return body.data;
  } catch (e) {
    if (e instanceof ApiError && e.status === 404) return null;
    throw e;
  }
}
