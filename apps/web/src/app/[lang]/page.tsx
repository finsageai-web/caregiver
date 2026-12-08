import Link from "next/link";
import { notFound } from "next/navigation";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { num } from "@/lib/format";

export default async function HomePage({ params }: PageProps<"/[lang]">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const h = dict.home;

  return (
    <>
      <section className="bg-brand-50">
        <div className="mx-auto max-w-5xl px-4 py-16 sm:py-24">
          <p className="text-sm font-medium text-brand-700">{h.eyebrow}</p>
          <h1 className="mt-3 max-w-2xl text-3xl font-semibold leading-tight tracking-tight text-stone-900 sm:text-5xl">
            {h.title}
          </h1>
          <p className="mt-5 max-w-2xl text-lg leading-relaxed text-stone-700">{h.lead}</p>
          <div className="mt-8 flex flex-wrap items-center gap-3">
            <Link
              href={`/${lang}/courses`}
              className="rounded-lg bg-brand-600 px-5 py-3 text-sm font-medium text-white hover:bg-brand-700"
            >
              {h.ctaCourses}
            </Link>
            <span className="text-sm text-stone-600">{h.appSoon}</span>
          </div>
        </div>
      </section>

      <section className="mx-auto max-w-5xl px-4 py-16">
        <h2 className="text-2xl font-semibold tracking-tight">{h.stepsTitle}</h2>
        <ol className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {h.steps.map((step, i) => (
            <li key={step.title} className="rounded-xl border border-stone-200 bg-white p-5">
              <span className="flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700">
                {num(i + 1, lang)}
              </span>
              <h3 className="mt-4 font-semibold">{step.title}</h3>
              <p className="mt-2 text-sm leading-relaxed text-stone-600">{step.body}</p>
            </li>
          ))}
        </ol>
      </section>

      <section className="border-t border-stone-200 bg-white">
        <div className="mx-auto flex max-w-5xl flex-col gap-4 px-4 py-14 sm:flex-row sm:items-center sm:justify-between">
          <div className="max-w-xl">
            <h2 className="text-xl font-semibold">{h.employersTitle}</h2>
            <p className="mt-2 text-stone-600">{h.employersBody}</p>
          </div>
          <Link
            href={`/${lang}/verify`}
            className="self-start rounded-lg border border-stone-300 px-5 py-3 text-sm font-medium hover:border-stone-500 sm:self-auto"
          >
            {h.employersCta}
          </Link>
        </div>
      </section>
    </>
  );
}
