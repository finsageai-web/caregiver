import type { Metadata } from "next";
import { notFound } from "next/navigation";
import {
  ButtonLink,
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

export async function generateMetadata({ params }: PageProps<"/[lang]/home-care">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const h = (await getDictionary(lang)).homeCare;
  return pageMetadata(lang, "/home-care", h.metaTitle, h.metaDescription);
}

export default async function HomeCarePage({ params }: PageProps<"/[lang]/home-care">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const h = dict.homeCare;

  return (
    <>
      <PageHero eyebrow={h.eyebrow} title={h.title} lead={h.lead}>
        <ButtonLink href={`/${lang}/contact#families`} icon="arrowRight">
          {dict.common.talkToUs}
        </ButtonLink>
        <p className="flex w-full items-center gap-2 text-[15px] font-medium text-amber-900">
          <Icon name="clock" className="h-5 w-5" />
          {h.status}
        </p>
      </PageHero>

      <Section labelledBy="types">
        <SectionHeading id="types" title={h.types.title} />
        <FeatureGrid items={h.types.items} icons={["heart", "users", "shield", "hand", "star", "home"]} />
      </Section>

      <Section tone="white" labelledBy="booking">
        <SectionHeading id="booking" title={h.booking.title} />
        <ul className="mt-10 grid gap-5 md:grid-cols-3">
          {h.booking.items.map((item, i) => (
            <li key={item.title} className="rounded-2xl border border-stone-200 bg-[#fbfbf9] p-7">
              <Icon name={(["clock", "calendar", "home"] as const)[i]} className="h-7 w-7 text-brand-700" />
              <h3 className="mt-4 text-xl font-semibold">{item.title}</h3>
              <p className="mt-2 leading-relaxed text-stone-600">{item.body}</p>
            </li>
          ))}
        </ul>
      </Section>

      <Section labelledBy="steps">
        <div className="grid gap-12 lg:grid-cols-2">
          <div>
            <SectionHeading id="steps" title={h.steps.title} />
            <Timeline items={h.steps.items} numbers={h.steps.items.map((_, i) => num(i + 1, lang))} />
          </div>
          <div className="self-start rounded-3xl bg-brand-900 p-8 text-white sm:p-10">
            <h2 className="flex items-center gap-3 text-2xl font-semibold">
              <Icon name="shield" className="h-7 w-7 text-brand-200" />
              {h.safety.title}
            </h2>
            <CheckList items={h.safety.items} className="mt-6 text-brand-50 [&_span:first-child]:bg-brand-700 [&_span:first-child]:text-white" />
          </div>
        </div>
      </Section>

      <Section tone="white" labelledBy="faq">
        <div className="mx-auto max-w-3xl">
          <SectionHeading id="faq" title={dict.common.faqTitle} center />
          <Faq items={h.faq} />
        </div>
      </Section>

      <CtaBand title={h.final.title} body={h.final.body}>
        <ButtonLink href={`/${lang}/contact#families`} variant="light" icon="arrowRight">
          {dict.common.talkToUs}
        </ButtonLink>
      </CtaBand>
    </>
  );
}
