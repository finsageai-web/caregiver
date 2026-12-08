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
  Timeline,
} from "@/components/ui/blocks";
import { Icon } from "@/components/ui/icon";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { num } from "@/lib/format";
import { pageMetadata } from "@/lib/seo";
import { site } from "@/lib/site";

export async function generateMetadata({ params }: PageProps<"/[lang]/caregivers">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const c = (await getDictionary(lang)).caregivers;
  return pageMetadata(lang, "/caregivers", c.metaTitle, c.metaDescription);
}

export default async function CaregiversPage({ params }: PageProps<"/[lang]/caregivers">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const c = dict.caregivers;
  const numbers = (n: number) => Array.from({ length: n }, (_, i) => num(i + 1, lang));
  const appCta = site.playStoreUrl ? (
    <ButtonLink href={site.playStoreUrl} icon="phone">
      {dict.common.getApp}
    </ButtonLink>
  ) : (
    <ButtonLink href={`/${lang}/courses`} icon="arrowRight">
      {dict.common.seeCourses}
    </ButtonLink>
  );

  return (
    <>
      <PageHero eyebrow={c.eyebrow} title={c.title} lead={c.lead}>
        {appCta}
        <ButtonLink href={`/${lang}/contact`} variant="secondary">
          {dict.common.talkToUs}
        </ButtonLink>
        {!site.playStoreUrl && <p className="w-full text-sm text-stone-600">{dict.common.appSoon}</p>}
      </PageHero>

      <Section labelledBy="why">
        <SectionHeading id="why" title={c.why.title} />
        <FeatureGrid items={c.why.items} icons={["language", "award", "globe", "file"]} columns={4} />
      </Section>

      <Section tone="white" labelledBy="steps">
        <div className="grid gap-12 lg:grid-cols-[1fr_1.3fr]">
          <div className="lg:sticky lg:top-24 lg:self-start">
            <SectionHeading id="steps" title={c.steps.title} lead={c.documents.lead} />
          </div>
          <Timeline items={c.steps.items} numbers={numbers(c.steps.items.length)} />
        </div>
      </Section>

      <Section labelledBy="documents">
        <SectionHeading id="documents" title={c.documents.title} />
        <div className="mt-10 grid gap-5 md:grid-cols-2">
          <div className="rounded-2xl border border-stone-200 bg-white p-7">
            <h3 className="flex items-center gap-3 text-lg font-semibold">
              <Icon name="file" className="h-6 w-6 text-brand-700" />
              {c.documents.now}
            </h3>
            <CheckList items={c.documents.nowItems} className="mt-5" />
          </div>
          <div className="rounded-2xl border border-stone-200 bg-white p-7">
            <h3 className="flex items-center gap-3 text-lg font-semibold">
              <Icon name="passport" className="h-6 w-6 text-brand-700" />
              {c.documents.later}
            </h3>
            <CheckList items={c.documents.laterItems} className="mt-5" />
          </div>
        </div>
      </Section>

      <Section tone="brand" labelledBy="overseas">
        <div className="grid gap-12 lg:grid-cols-[1fr_1.3fr]">
          <div className="lg:sticky lg:top-24 lg:self-start">
            <SectionHeading id="overseas" title={c.overseas.title} lead={c.overseas.lead} />
          </div>
          <Timeline items={c.overseas.items} numbers={numbers(c.overseas.items.length)} />
        </div>
      </Section>

      <Section labelledBy="fees">
        <div className="grid gap-5 lg:grid-cols-2">
          <Callout title={c.fees.title}>
            <p id="fees">{c.fees.body}</p>
          </Callout>
          <Callout title={c.warning.title} tone="warning">
            <p>{c.warning.body}</p>
          </Callout>
        </div>
      </Section>

      <Section tone="white" labelledBy="faq">
        <div className="mx-auto max-w-3xl">
          <SectionHeading id="faq" title={dict.common.faqTitle} center />
          <Faq items={c.faq} />
        </div>
      </Section>

      <CtaBand title={c.final.title} body={c.final.body}>
        <ButtonLink href={site.playStoreUrl ?? `/${lang}/courses`} variant="light" icon="arrowRight">
          {site.playStoreUrl ? dict.common.getApp : dict.common.seeCourses}
        </ButtonLink>
      </CtaBand>
    </>
  );
}
