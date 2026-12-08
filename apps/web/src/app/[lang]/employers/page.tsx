import type { Metadata } from "next";
import { notFound } from "next/navigation";
import {
  ButtonLink,
  Callout,
  CheckList,
  CtaBand,
  Faq,
  FeatureGrid,
  PageHero,
  Section,
  SectionHeading,
} from "@/components/ui/blocks";
import { StatusPill } from "@/components/status-pill";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { num } from "@/lib/format";
import { pageMetadata } from "@/lib/seo";
import { site } from "@/lib/site";

export async function generateMetadata({ params }: PageProps<"/[lang]/employers">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const e = (await getDictionary(lang)).employers;
  return pageMetadata(lang, "/employers", e.metaTitle, e.metaDescription);
}

export default async function EmployersPage({ params }: PageProps<"/[lang]/employers">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const e = dict.employers;

  return (
    <>
      <PageHero eyebrow={e.eyebrow} title={e.title} lead={e.lead}>
        <ButtonLink href={`/${lang}/contact#employers`} icon="arrowRight">
          {e.primary}
        </ButtonLink>
        <ButtonLink href={`/${lang}/verify`} variant="secondary">
          {e.secondary}
        </ButtonLink>
      </PageHero>

      <Section labelledBy="why">
        <SectionHeading id="why" title={e.why.title} />
        <FeatureGrid items={e.why.items} icons={["shield", "book", "award", "file", "hand", "heart"]} />
      </Section>

      <Section tone="white" labelledBy="process">
        <SectionHeading id="process" title={e.process.title} lead={e.process.lead} />
        <ol className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {e.process.items.map((step, i) => (
            <li key={step.title} className="rounded-2xl border border-stone-200 bg-[#fbfbf9] p-6">
              <span className="text-sm font-semibold text-brand-700">{num(`0${i + 1}`, lang)}</span>
              <h3 className="mt-2 text-lg font-semibold">{step.title}</h3>
              <p className="mt-2 leading-relaxed text-stone-600">{step.body}</p>
            </li>
          ))}
        </ol>
      </Section>

      <Section labelledBy="countries">
        <SectionHeading id="countries" title={e.countries.title} lead={e.countries.lead} />
        <ul className="mt-10 grid gap-5 md:grid-cols-2">
          {e.countries.items.map((country, i) => (
            <li
              key={country.name}
              className={`rounded-2xl border p-7 ${i === 0 ? "border-brand-300 bg-brand-50" : "border-stone-200 bg-white"}`}
            >
              <div className="flex items-center justify-between gap-3">
                <h3 className="text-xl font-semibold">{country.name}</h3>
                <StatusPill tone={i === 0 ? "primary" : i === e.countries.items.length - 1 ? "closed" : "neutral"}>
                  {country.status}
                </StatusPill>
              </div>
              <CheckList items={country.points} className="mt-5 text-stone-700" />
            </li>
          ))}
        </ul>
      </Section>

      <Section tone="white" labelledBy="need">
        <div className="grid gap-10 lg:grid-cols-2">
          <div>
            <SectionHeading id="need" title={e.need.title} />
            <CheckList items={e.need.items} className="mt-8" />
          </div>
          <div className="self-start">
            <Callout title={e.licence.title}>
              <p>{e.licence.body}</p>
              <p className="mt-3 font-medium">
                {site.recruitingLicence ? `${e.licence.number} ${site.recruitingLicence}` : e.licence.pending}
              </p>
            </Callout>
          </div>
        </div>
      </Section>

      <Section labelledBy="faq">
        <div className="mx-auto max-w-3xl">
          <SectionHeading id="faq" title={dict.common.faqTitle} center />
          <Faq items={e.faq} />
        </div>
      </Section>

      <CtaBand title={e.final.title} body={e.final.body}>
        <ButtonLink href={`/${lang}/contact#employers`} variant="light" icon="arrowRight">
          {e.primary}
        </ButtonLink>
      </CtaBand>
    </>
  );
}
