import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { ButtonLink, CheckList, CtaBand, FeatureGrid, PageHero, Section, SectionHeading } from "@/components/ui/blocks";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { pageMetadata } from "@/lib/seo";

export async function generateMetadata({ params }: PageProps<"/[lang]/about">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const a = (await getDictionary(lang)).about;
  return pageMetadata(lang, "/about", a.metaTitle, a.metaDescription);
}

export default async function AboutPage({ params }: PageProps<"/[lang]/about">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const a = dict.about;

  return (
    <>
      <PageHero eyebrow={a.eyebrow} title={a.title} lead={a.lead} />

      <Section labelledBy="mission">
        <div className="grid gap-10 lg:grid-cols-2">
          <div className="rounded-3xl bg-brand-900 p-8 text-white sm:p-10">
            <h2 id="mission" className="text-sm font-semibold uppercase tracking-wider text-brand-200">
              {a.mission.title}
            </h2>
            <p className="mt-4 text-balance text-2xl font-medium leading-snug sm:text-3xl">{a.mission.body}</p>
          </div>
          <div>
            <h2 className="text-2xl font-semibold tracking-tight">{a.what.title}</h2>
            <CheckList items={a.what.items} className="mt-6 text-lg" />
          </div>
        </div>
      </Section>

      <Section tone="white" labelledBy="principles">
        <SectionHeading id="principles" title={a.principles.title} />
        <FeatureGrid items={a.principles.items} icons={["shield", "hand", "book", "file", "plane", "language"]} />
      </Section>

      <CtaBand title={a.final.title} body={a.final.body}>
        <ButtonLink href={`/${lang}/contact`} variant="light" icon="arrowRight">
          {dict.common.talkToUs}
        </ButtonLink>
      </CtaBand>
    </>
  );
}
