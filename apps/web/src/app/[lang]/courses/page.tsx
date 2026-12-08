import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { Notice } from "@/components/notice";
import { Container, PageHero } from "@/components/ui/blocks";
import { Icon, type IconName } from "@/components/ui/icon";
import { isLocale, type Locale } from "@/i18n/config";
import { getDictionary, type Dictionary } from "@/i18n/dictionaries";
import { listCourses, type CourseLevel } from "@/lib/api";
import { money, num, t } from "@/lib/format";
import { levelStyles } from "@/lib/levels";
import { pageMetadata } from "@/lib/seo";

export async function generateMetadata({ params }: PageProps<"/[lang]/courses">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const c = (await getDictionary(lang)).courses;
  return pageMetadata(lang, "/courses", c.title, c.metaDescription);
}

const levelOrder: CourseLevel[] = ["foundation", "specialised", "overseas_ready"];
const levelIcons: Record<CourseLevel, IconName> = { foundation: "book", specialised: "heart", overseas_ready: "plane" };

export default async function CoursesPage({ params }: PageProps<"/[lang]/courses">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const c = dict.courses;

  return (
    <>
      <PageHero eyebrow={c.eyebrow} title={c.title} lead={c.lead} />
      <Container className="py-14 sm:py-16">
        <h2 className="text-2xl font-semibold tracking-tight">{c.levelsTitle}</h2>
        <ol className="mt-6 grid gap-5 md:grid-cols-3">
          {levelOrder.map((level, i) => (
            <li key={level} className="rounded-2xl border border-stone-200 bg-white p-6">
              <div className="flex items-center gap-3">
                <span className={`flex h-10 w-10 items-center justify-center rounded-xl ring-1 ${levelStyles[level]}`}>
                  <Icon name={levelIcons[level]} className="h-5 w-5" />
                </span>
                <h3 className="text-lg font-semibold">
                  {num(i + 1, lang)}. {c.levels[level]}
                </h3>
              </div>
              <p className="mt-3 leading-relaxed text-stone-600">{dict.home.training.items[i].body}</p>
            </li>
          ))}
        </ol>

        <h2 className="mt-16 text-2xl font-semibold tracking-tight">{c.allCourses}</h2>
        <div className="mt-6">
          <Suspense fallback={<Notice>{c.loading}</Notice>}>
            <CourseList lang={lang} dict={dict} />
          </Suspense>
        </div>
      </Container>
    </>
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
    <ul className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      {courses.map((course) => (
        <li key={course.slug}>
          <Link
            href={`/${lang}/courses/${course.slug}`}
            className="group flex h-full flex-col rounded-2xl border border-stone-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-lg hover:shadow-brand-900/5"
          >
            <span className={`self-start rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ${levelStyles[course.level]}`}>
              {c.levels[course.level]}
            </span>
            <h3 className="mt-4 text-xl font-semibold">{course.title}</h3>
            {course.description && <p className="mt-2 line-clamp-3 leading-relaxed text-stone-600">{course.description}</p>}
            <ul className="mt-auto flex flex-wrap gap-x-4 gap-y-1 pt-5 text-[15px] text-stone-600">
              <li className="font-semibold text-stone-900">
                {course.fee.amount === 0 ? c.free : money(course.fee.amount, course.fee.currency, lang)}
              </li>
              {course.duration_hours ? (
                <li className="flex items-center gap-1.5">
                  <Icon name="clock" className="h-4 w-4" />
                  {t(c.hours, { n: num(course.duration_hours, lang) })}
                </li>
              ) : null}
              {course.requires_practical && <li>{c.practical}</li>}
            </ul>
            <span className="mt-5 inline-flex items-center gap-2 font-semibold text-brand-700">
              {c.view}
              <Icon name="arrowRight" className="h-5 w-5 transition group-hover:translate-x-1" />
            </span>
          </Link>
        </li>
      ))}
    </ul>
  );
}
