import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Icon, type IconName } from "@/components/ui/icon";
import {
  ButtonLink,
  Container,
  CtaBand,
  Faq,
  FeatureGrid,
  Section,
  SectionHeading,
} from "@/components/ui/blocks";
import { StatusPill } from "@/components/status-pill";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { num } from "@/lib/format";
import { pageMetadata } from "@/lib/seo";

export async function generateMetadata({ params }: PageProps<"/[lang]">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const dict = await getDictionary(lang);
  return pageMetadata(lang, "", undefined, dict.meta.description);
}

const trustIcons: IconName[] = ["shield", "award", "search", "hand"];
const audienceIcons: IconName[] = ["users", "globe", "home"];
const trainingIcons: IconName[] = ["book", "heart", "plane"];

export default async function HomePage({ params }: PageProps<"/[lang]">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const h = dict.home;
  const audienceLinks = [`/${lang}/caregivers`, `/${lang}/employers`, `/${lang}/home-care`];

  return (
    <>
      {/* Hero */}
      <section className="relative overflow-hidden bg-gradient-to-b from-brand-50 via-brand-50/60 to-[#fbfbf9]">
        <div aria-hidden="true" className="absolute -right-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-brand-100/70" />
        <Container className="relative grid items-center gap-14 py-14 sm:py-20 lg:grid-cols-[1.2fr_1fr] lg:py-24">
          <div>
            <p className="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-sm font-medium text-brand-800 ring-1 ring-brand-200">
              <Icon name="heart" className="h-4 w-4" />
              {h.eyebrow}
            </p>
            <h1 className="mt-5 text-balance text-4xl font-semibold leading-[1.15] tracking-tight text-stone-900 sm:text-5xl lg:text-[3.4rem]">
              {h.title}
            </h1>
            <p className="mt-6 max-w-xl text-pretty text-lg leading-relaxed text-stone-700 sm:text-xl">{h.lead}</p>
            <div className="mt-9 flex flex-wrap gap-3">
              <ButtonLink href={`/${lang}/caregivers`} icon="arrowRight">
                {h.primary}
              </ButtonLink>
              <ButtonLink href={`/${lang}/employers`} variant="secondary">
                {h.secondary}
              </ButtonLink>
            </div>
            <p className="mt-5 flex items-center gap-2 text-sm text-stone-600">
              <Icon name="phone" className="h-4 w-4 text-brand-700" />
              {dict.common.appSoon}
            </p>
          </div>
          <ProfileCard card={h.card} sample={dict.common.sample} />
        </Container>
      </section>

      {/* Trust strip */}
      <section aria-label={h.trust.map((t) => t.title).join(", ")} className="border-y border-stone-200/70 bg-white">
        <Container>
          <ul className="grid gap-px overflow-hidden sm:grid-cols-2 lg:grid-cols-4">
            {h.trust.map((item, i) => (
              <li key={item.title} className="flex gap-4 py-7 lg:px-5 lg:first:pl-0">
                <Icon name={trustIcons[i]} className="mt-0.5 h-6 w-6 shrink-0 text-brand-700" />
                <div>
                  <h2 className="font-semibold">{item.title}</h2>
                  <p className="mt-1 text-[15px] leading-relaxed text-stone-600">{item.body}</p>
                </div>
              </li>
            ))}
          </ul>
        </Container>
      </section>

      {/* Audiences */}
      <Section labelledBy="audiences">
        <SectionHeading id="audiences" eyebrow={h.audiences.eyebrow} title={h.audiences.title} />
        <ul className="mt-10 grid gap-5 lg:grid-cols-3">
          {h.audiences.items.map((item, i) => (
            <li key={item.title}>
              <Link
                href={audienceLinks[i]}
                className="group flex h-full flex-col rounded-2xl border border-stone-200 bg-white p-7 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-lg hover:shadow-brand-900/5"
              >
                <span className="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-700 text-white">
                  <Icon name={audienceIcons[i]} className="h-6 w-6" />
                </span>
                <h3 className="mt-5 text-xl font-semibold">{item.title}</h3>
                <p className="mt-2 flex-1 leading-relaxed text-stone-600">{item.body}</p>
                <span className="mt-6 inline-flex items-center gap-2 font-semibold text-brand-700">
                  {item.cta}
                  <Icon name="arrowRight" className="h-5 w-5 transition group-hover:translate-x-1" />
                </span>
              </Link>
            </li>
          ))}
        </ul>
      </Section>

      {/* Journey */}
      <Section tone="white" labelledBy="journey">
        <SectionHeading id="journey" eyebrow={h.journey.eyebrow} title={h.journey.title} />
        <ol className="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
          {h.journey.steps.map((step, i) => (
            <li key={step.title} className="relative">
              <span className="text-5xl font-semibold text-brand-600">{num(`0${i + 1}`, lang)}</span>
              <h3 className="mt-3 text-lg font-semibold">{step.title}</h3>
              <p className="mt-2 leading-relaxed text-stone-600">{step.body}</p>
            </li>
          ))}
        </ol>
      </Section>

      {/* Destinations */}
      <Section labelledBy="destinations">
        <div className="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
          <SectionHeading id="destinations" eyebrow={h.destinations.eyebrow} title={h.destinations.title} lead={h.destinations.lead} />
          <ButtonLink href={`/${lang}/employers`} variant="secondary" icon="arrowRight">
            {h.destinations.cta}
          </ButtonLink>
        </div>
        <ul className="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {h.destinations.items.map((d, i) => (
            <li
              key={d.name}
              className={`flex flex-col rounded-2xl border p-6 ${i === 0 ? "border-brand-300 bg-brand-50" : "border-stone-200 bg-white"}`}
            >
              <div className="flex items-center justify-between gap-3">
                <h3 className="text-lg font-semibold">{d.name}</h3>
                <StatusPill tone={i === 0 ? "primary" : i === 3 ? "closed" : "neutral"}>{d.status}</StatusPill>
              </div>
              <p className="mt-3 leading-relaxed text-stone-600">{d.body}</p>
            </li>
          ))}
        </ul>
      </Section>

      {/* Training */}
      <Section tone="brand" labelledBy="training">
        <div className="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
          <SectionHeading id="training" eyebrow={h.training.eyebrow} title={h.training.title} />
          <ButtonLink href={`/${lang}/courses`} variant="secondary" icon="arrowRight">
            {dict.common.seeCourses}
          </ButtonLink>
        </div>
        <FeatureGrid items={h.training.items} icons={trainingIcons} />
      </Section>

      {/* Certificate check */}
      <Section labelledBy="verify-cta">
        <div className="grid items-center gap-8 rounded-3xl border border-stone-200 bg-white p-8 sm:p-12 lg:grid-cols-[1fr_auto]">
          <div className="flex gap-5">
            <span className="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-800 sm:flex">
              <Icon name="award" className="h-7 w-7" />
            </span>
            <div>
              <h2 id="verify-cta" className="text-2xl font-semibold tracking-tight">
                {h.verify.title}
              </h2>
              <p className="mt-2 max-w-2xl text-lg leading-relaxed text-stone-600">{h.verify.body}</p>
            </div>
          </div>
          <ButtonLink href={`/${lang}/verify`} icon="search">
            {h.verify.cta}
          </ButtonLink>
        </div>
      </Section>

      {/* FAQ */}
      <Section tone="white" labelledBy="faq">
        <div className="mx-auto max-w-3xl">
          <SectionHeading id="faq" title={dict.common.faqTitle} center />
          <Faq items={h.faq} />
        </div>
      </Section>

      <CtaBand title={h.final.title} body={h.final.body}>
        <ButtonLink href={`/${lang}/caregivers`} variant="light" icon="arrowRight">
          {h.primary}
        </ButtonLink>
        <ButtonLink href={`/${lang}/courses`} variant="primary">
          {dict.common.seeCourses}
        </ButtonLink>
      </CtaBand>
    </>
  );
}

/** Illustrative profile card built in HTML, clearly labelled as a sample. */
function ProfileCard({
  card,
  sample,
}: {
  card: { label: string; name: string; role: string; checks: string[]; code: string; status: string };
  sample: string;
}) {
  return (
    <figure className="relative mx-auto w-full max-w-md" aria-label={`${card.label} (${sample})`}>
      <div aria-hidden="true" className="absolute -inset-4 rotate-3 rounded-[2rem] bg-brand-700/10" />
      <div className="relative rounded-3xl border border-stone-200 bg-white p-6 shadow-xl shadow-brand-950/10 sm:p-7">
        <div className="flex items-center justify-between">
          <p className="text-sm font-medium text-stone-600">{card.label}</p>
          <span className="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wider text-stone-600">
            {sample}
          </span>
        </div>
        <div className="mt-5 flex items-center gap-4">
          <span aria-hidden="true" className="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-brand-200 to-brand-500 text-white">
            <Icon name="users" className="h-7 w-7" />
          </span>
          <div>
            <p className="flex items-center gap-2 text-lg font-semibold">
              {card.name}
              <span className="inline-flex h-5 w-5 items-center justify-center rounded-full bg-brand-700 text-white">
                <Icon name="check" className="h-3.5 w-3.5" />
              </span>
            </p>
            <p className="text-[15px] text-stone-600">{card.role}</p>
          </div>
        </div>
        <ul className="mt-6 space-y-3">
          {card.checks.map((check) => (
            <li key={check} className="flex items-center gap-3 text-[15px]">
              <span className="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800">
                <Icon name="check" className="h-4 w-4" />
              </span>
              {check}
            </li>
          ))}
        </ul>
        <div className="mt-6 flex items-center justify-between rounded-2xl bg-stone-50 px-4 py-3">
          <div>
            <p className="text-xs text-stone-600">{card.code}</p>
            <p className="font-mono text-[15px] font-semibold tracking-wider" lang="en">
              CG-XXXX-XXXX
            </p>
          </div>
          <span className="rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800">{card.status}</span>
        </div>
      </div>
    </figure>
  );
}
