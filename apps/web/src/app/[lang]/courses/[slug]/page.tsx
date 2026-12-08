import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { Notice } from "@/components/notice";
import { isLocale, type Locale } from "@/i18n/config";
import { getDictionary, type Dictionary } from "@/i18n/dictionaries";
import { getCourse } from "@/lib/api";
import { dateTime, money, num, t } from "@/lib/format";

// The slug is only known at request time, so everything that reads it streams inside Suspense.
export default function CoursePage({ params }: PageProps<"/[lang]/courses/[slug]">) {
  return (
    <div className="mx-auto max-w-3xl px-4 py-12">
      <Suspense fallback={<div className="h-40" aria-busy="true" />}>
        <CoursePageContent params={params} />
      </Suspense>
    </div>
  );
}

async function CoursePageContent({ params }: Pick<PageProps<"/[lang]/courses/[slug]">, "params">) {
  const { lang, slug } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);

  return (
    <>
      <Link href={`/${lang}/courses`} className="text-sm text-brand-700 hover:underline">
        ← {dict.courses.back}
      </Link>
      <CourseDetail slug={slug} lang={lang} dict={dict} />
    </>
  );
}

async function CourseDetail({ slug, lang, dict }: { slug: string; lang: Locale; dict: Dictionary }) {
  const c = dict.courses;
  let course;
  try {
    course = await getCourse(slug, lang);
  } catch {
    return <div className="mt-6"><Notice tone="error">{c.error}</Notice></div>;
  }
  if (!course) notFound();

  return (
    <article className="mt-6">
      <span className="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">
        {c.levels[course.level]}
      </span>
      <h1 className="mt-3 text-3xl font-semibold tracking-tight">{course.title}</h1>
      {course.description && <p className="mt-3 text-lg text-stone-600">{course.description}</p>}

      <ul className="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-stone-600">
        <li className="font-medium text-stone-900">
          {course.fee.amount === 0 ? c.free : money(course.fee.amount, course.fee.currency, lang)}
        </li>
        {course.duration_hours ? <li>{t(c.hours, { n: num(course.duration_hours, lang) })}</li> : null}
        {course.requires_practical && <li>{c.practical}</li>}
        {course.certificate_validity_months ? (
          <li>{t(c.validity, { n: num(course.certificate_validity_months, lang) })}</li>
        ) : null}
      </ul>

      <section className="mt-10">
        <h2 className="text-xl font-semibold">{c.modules}</h2>
        <ol className="mt-4 space-y-4">
          {course.modules.map((m, i) => (
            <li key={m.id} className="rounded-xl border border-stone-200 bg-white p-5">
              <h3 className="font-semibold">
                {num(i + 1, lang)}. {m.title}
              </h3>
              <ul className="mt-3 space-y-2 text-sm">
                {m.lessons.map((l) => (
                  <li key={l.id} className="flex items-center justify-between gap-4">
                    <span>{l.title}</span>
                    <span className="shrink-0 text-stone-500">
                      {c.lessonTypes[l.type]}
                      {l.duration_minutes ? ` · ${t(c.minutes, { n: num(l.duration_minutes, lang) })}` : ""}
                    </span>
                  </li>
                ))}
              </ul>
            </li>
          ))}
        </ol>
      </section>

      {course.assessments.length > 0 && (
        <section className="mt-10">
          <h2 className="text-xl font-semibold">{c.assessments}</h2>
          <ul className="mt-4 space-y-2 text-sm">
            {course.assessments.map((a) => (
              <li key={a.id} className="flex justify-between gap-4 rounded-lg border border-stone-200 bg-white px-4 py-3">
                <span>{a.title}</span>
                <span className="text-stone-500">
                  {a.type === "quiz" && a.question_count > 0 ? `${t(c.questions, { n: num(a.question_count, lang) })} · ` : ""}
                  {t(c.passMark, { n: num(a.pass_mark, lang) })}
                </span>
              </li>
            ))}
          </ul>
        </section>
      )}

      {course.requires_practical && (
        <section className="mt-10">
          <h2 className="text-xl font-semibold">{c.batches}</h2>
          {course.upcoming_batches && course.upcoming_batches.length > 0 ? (
            <ul className="mt-4 space-y-2 text-sm">
              {course.upcoming_batches.map((b) => (
                <li key={b.id} className="flex justify-between gap-4 rounded-lg border border-stone-200 bg-white px-4 py-3">
                  <span>
                    {b.name}
                    {b.venue ? ` · ${b.venue}` : ""}
                    <span className="block text-stone-500">{dateTime(b.starts_at, lang)}</span>
                  </span>
                  <span className="text-stone-500">{t(c.seatsLeft, { n: num(b.seats_left, lang) })}</span>
                </li>
              ))}
            </ul>
          ) : (
            <p className="mt-3 text-sm text-stone-600">{c.noBatches}</p>
          )}
        </section>
      )}

      <p className="mt-10 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-900">{c.enrollInApp}</p>
    </article>
  );
}
