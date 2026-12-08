import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { VerifyForm } from "@/components/verify-form";
import { VerifyHelp } from "@/components/verify-help";
import { Container } from "@/components/ui/blocks";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { pageMetadata } from "@/lib/seo";

export async function generateMetadata({ params }: PageProps<"/[lang]/verify">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const v = (await getDictionary(lang)).verify;
  return pageMetadata(lang, "/verify", v.title, v.metaDescription);
}

export default async function VerifyPage({ params }: PageProps<"/[lang]/verify">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const v = (await getDictionary(lang)).verify;

  return (
    <div className="bg-gradient-to-b from-brand-50 to-[#fbfbf9]">
      <Container className="grid gap-12 py-14 sm:py-20 lg:grid-cols-[1.2fr_1fr]">
        <div>
          <p className="text-sm font-semibold uppercase tracking-wider text-brand-700">{v.eyebrow}</p>
          <h1 className="mt-3 text-4xl font-semibold tracking-tight sm:text-5xl">{v.title}</h1>
          <p className="mt-5 max-w-xl text-lg leading-relaxed text-stone-700">{v.lead}</p>
          <div className="mt-8 max-w-xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <VerifyForm lang={lang} labels={v} />
          </div>
          <p className="mt-4 max-w-xl text-[15px] text-stone-600">{v.privacy}</p>
        </div>
        <VerifyHelp how={v.how} />
      </Container>
    </div>
  );
}
