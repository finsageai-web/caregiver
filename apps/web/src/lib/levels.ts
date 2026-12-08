import type { CourseLevel } from "./api";

/** Badge colours per course level, shared by the catalogue, course page and certificate check. */
export const levelStyles: Record<CourseLevel, string> = {
  foundation: "bg-brand-50 text-brand-800 ring-brand-200",
  specialised: "bg-violet-50 text-violet-800 ring-violet-200",
  overseas_ready: "bg-amber-50 text-amber-900 ring-amber-200",
};
