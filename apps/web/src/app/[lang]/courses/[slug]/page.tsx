import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { Notice } from "@/components/notice";
import { Container } from "@/components/ui/blocks";
import { Icon } from "@/components/ui/icon";
import { isLocale, type Locale } from "@/i18n/config";
import { getDictionary, type Dictionary } from "@/i18n/dictionaries";
import { getCachedCourse } from "@/lib/catalogue";
import { dateTime, money, num, t } from "@/lib/format";
import { levelStyles } from "@/lib/levels";

// The slug is only known at request time, so everything that reads it streams inside Suspense.
export default function CoursePage({ params }: PageProps<"/[lang]/courses/[slug]">) {
  return (
    <Suspense fallback={<CourseSkeleton />}>
      <CoursePageContent params={params} />
    </Suspense>
  );
}

async function CoursePageContent({ params }: Pick<PageProps<"/[lang]/courses/[slug]">, "params">) {
  const { lang, slug } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  return <CourseDetail slug={slug} lang={lang} dict={dict} />;
}

async function CourseDetail({ slug, lang, dict }: { slug: string; lang: Locale; dict: Dictionary }) {
  const c = dict.courses;
  let course;
  try {
    course = await getCachedCourse(slug, lang);
  } catch {
    return (
      <Container className="py-14">
        <Notice tone="error">{c.error}</Notice>
      </Container>
    );
  }
  if (!course) notFound();
  const lessonCount = course.modules.reduce((sum, m) => sum + m.lessons.length, 0);

  return (
    <article className="min-h-screen">
      <header className="border-b border-stone-200/70 bg-gradient-to-b from-brand-50 to-[#fbfbf9]">
        <Container className="py-12 sm:py-16">
          <Link href={`/${lang}/courses`} className="inline-flex min-h-10 items-center gap-1 font-medium text-brand-700 hover:underline">
            <Icon name="arrowRight" className="h-4 w-4 rotate-180" />
            {c.back}
          </Link>
          <p className="mt-4">
            <span className={`rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ${levelStyles[course.level]}`}>
              {c.levels[course.level]}
            </span>
          </p>
          <h1 className="mt-4 max-w-3xl text-balance text-4xl font-semibold tracking-tight sm:text-5xl">{course.title}</h1>
          {course.description && <p className="mt-4 max-w-2xl text-lg leading-relaxed text-stone-700">{course.description}</p>}
          <ul className="mt-8 flex flex-wrap gap-3 text-[15px]">
            <Fact icon="award" strong>
              {course.fee.amount === 0 ? c.free : money(course.fee.amount, course.fee.currency, lang)}
            </Fact>
            {course.duration_hours ? <Fact icon="clock">{t(c.hours, { n: num(course.duration_hours, lang) })}</Fact> : null}
            <Fact icon="book">{t(c.lessons, { n: num(lessonCount, lang) })}</Fact>
            {course.requires_practical && <Fact icon="hand">{c.practical}</Fact>}
            {course.certificate_validity_months ? (
              <Fact icon="calendar">{t(c.validity, { n: num(course.certificate_validity_months, lang) })}</Fact>
            ) : null}
          </ul>
        </Container>
      </header>

      <Container className="grid gap-12 py-14 lg:grid-cols-[1.6fr_1fr]">
        <section aria-labelledby="modules">
          <h2 id="modules" className="text-2xl font-semibold tracking-tight">
            {c.modules}
          </h2>
          <ol className="mt-6 space-y-4">
            {course.modules.map((m, i) => (
              <li key={m.id} className="rounded-2xl border border-stone-200 bg-white p-6">
                <h3 className="text-lg font-semibold">
                  <span className="text-brand-700">{num(i + 1, lang)}.</span> {m.title}
                </h3>
                <ul className="mt-4 divide-y divide-stone-100">
                  {m.lessons.map((l) => (
                    <li key={l.id} className="flex items-center justify-between gap-4 py-2.5">
                      <span>{l.title}</span>
                      <span className="shrink-0 text-[15px] text-stone-600">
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

        <aside className="space-y-8">
          {course.assessments.length > 0 && (
            <section aria-labelledby="tests">
              <h2 id="tests" className="text-xl font-semibold">
                {c.assessments}
              </h2>
              <ul className="mt-4 space-y-3">
                {course.assessments.map((a) => (
                  <li key={a.id} className="rounded-xl border border-stone-200 bg-white px-5 py-4">
                    <p className="font-medium">{a.title}</p>
                    <p className="mt-1 text-[15px] text-stone-600">
                      {a.type === "quiz" && a.question_count > 0 ? `${t(c.questions, { n: num(a.question_count, lang) })} · ` : ""}
                      {t(c.passMark, { n: num(a.pass_mark, lang) })}
                    </p>
                  </li>
                ))}
              </ul>
            </section>
          )}

          {course.requires_practical && (
            <section aria-labelledby="batches">
              <h2 id="batches" className="text-xl font-semibold">
                {c.batches}
              </h2>
              {course.upcoming_batches && course.upcoming_batches.length > 0 ? (
                <ul className="mt-4 space-y-3">
                  {course.upcoming_batches.map((b) => (
                    <li key={b.id} className="rounded-xl border border-stone-200 bg-white px-5 py-4">
                      <p className="font-medium">{b.name}</p>
                      <p className="mt-1 text-[15px] text-stone-600">
                        {dateTime(b.starts_at, lang)}
                        {b.venue ? ` · ${b.venue}` : ""}
                      </p>
                      <p className="mt-1 text-[15px] font-medium text-brand-800">{t(c.seatsLeft, { n: num(b.seats_left, lang) })}</p>
                    </li>
                  ))}
                </ul>
              ) : (
                <p className="mt-3 text-stone-600">{c.noBatches}</p>
              )}
            </section>
          )}

          <p className="flex gap-3 rounded-2xl bg-brand-900 p-6 text-white">
            <Icon name="phone" className="mt-0.5 h-6 w-6 shrink-0 text-brand-200" />
            <span>
              <span className="block font-semibold">{c.enrollInApp}</span>
              <span className="mt-1 block text-brand-100">{dict.common.appSoon}</span>
            </span>
          </p>
        </aside>
      </Container>
    </article>
  );
}

function Fact({ icon, children, strong = false }: { icon: Parameters<typeof Icon>[0]["name"]; children: React.ReactNode; strong?: boolean }) {
  return (
    <li className={`inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 ring-1 ring-stone-200 ${strong ? "font-semibold" : "text-stone-700"}`}>
      <Icon name={icon} className="h-4 w-4 text-brand-700" />
      {children}
    </li>
  );
}

/** Same outline as the loaded page, so nothing jumps when the course arrives. */
function CourseSkeleton() {
  return (
    <div aria-busy="true" className="min-h-screen">
      <div className="border-b border-stone-200/70 bg-gradient-to-b from-brand-50 to-[#fbfbf9]">
        <Container className="py-12 sm:py-16">
          <div className="h-10 w-32 rounded bg-stone-200/70" />
          <div className="mt-4 h-5 w-24 rounded-full bg-stone-200/70" />
          <div className="mt-4 h-12 max-w-xl rounded-lg bg-stone-200/70" />
          <div className="mt-4 h-6 max-w-2xl rounded bg-stone-200/50" />
          <div className="mt-8 h-10 max-w-lg rounded-full bg-stone-200/50" />
        </Container>
      </div>
    </div>
  );
}
