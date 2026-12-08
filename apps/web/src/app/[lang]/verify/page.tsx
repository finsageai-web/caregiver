import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { VerifyForm } from "@/components/verify-form";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";

export async function generateMetadata({ params }: PageProps<"/[lang]/verify">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  return { title: (await getDictionary(lang)).verify.title };
}

export default async function VerifyPage({ params }: PageProps<"/[lang]/verify">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const v = (await getDictionary(lang)).verify;

  return (
    <div className="mx-auto max-w-xl px-4 py-12">
      <h1 className="text-3xl font-semibold tracking-tight">{v.title}</h1>
      <p className="mt-3 text-stone-600">{v.lead}</p>
      <div className="mt-8">
        <VerifyForm lang={lang} labels={v} />
      </div>
    </div>
  );
}
