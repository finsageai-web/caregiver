import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { Notice } from "@/components/notice";
import { isLocale, type Locale } from "@/i18n/config";
import { getDictionary, type Dictionary } from "@/i18n/dictionaries";
import { listCourses } from "@/lib/api";
import { money, num, t } from "@/lib/format";

export async function generateMetadata({ params }: PageProps<"/[lang]/courses">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  return { title: (await getDictionary(lang)).courses.title };
}

export default async function CoursesPage({ params }: PageProps<"/[lang]/courses">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);

  return (
    <div className="mx-auto max-w-5xl px-4 py-12">
      <h1 className="text-3xl font-semibold tracking-tight">{dict.courses.title}</h1>
      <p className="mt-3 max-w-2xl text-stone-600">{dict.courses.lead}</p>
      <div className="mt-8">
        <Suspense fallback={<Notice>{dict.courses.loading}</Notice>}>
          <CourseList lang={lang} dict={dict} />
        </Suspense>
      </div>
    </div>
  );
}

async function CourseList({ lang, dict }: { lang: Locale; dict: Dictionary }) {
  const c = dict.courses;
  let courses;
  try {
    courses = await listCourses(lang);
  } catch {
    return <Notice tone="error">{c.error}</Notice>;
  }
  if (courses.length === 0) return <Notice>{c.empty}</Notice>;

  return (
    <ul className="grid gap-5 sm:grid-cols-2">
      {courses.map((course) => (
        <li key={course.slug}>
          <Link
            href={`/${lang}/courses/${course.slug}`}
            className="flex h-full flex-col rounded-xl border border-stone-200 bg-white p-5 transition hover:border-brand-600"
          >
            <span className="self-start rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">
              {c.levels[course.level]}
            </span>
            <h2 className="mt-3 text-lg font-semibold">{course.title}</h2>
            {course.description && <p className="mt-2 line-clamp-3 text-sm text-stone-600">{course.description}</p>}
            <dl className="mt-auto flex flex-wrap gap-x-4 gap-y-1 pt-4 text-sm text-stone-500">
              <dd className="font-medium text-stone-800">
                {course.fee.amount === 0 ? c.free : money(course.fee.amount, course.fee.currency, lang)}
              </dd>
              {course.duration_hours ? <dd>{t(c.hours, { n: num(course.duration_hours, lang) })}</dd> : null}
              {course.requires_practical && <dd>{c.practical}</dd>}
            </dl>
          </Link>
        </li>
      ))}
    </ul>
  );
}
