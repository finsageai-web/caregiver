import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { Notice } from "@/components/notice";
import { isLocale, type Locale } from "@/i18n/config";
import { getDictionary, type Dictionary } from "@/i18n/dictionaries";
import { verifyCertificate } from "@/lib/api";
import { CERTIFICATE_CODE, date, normalizeCode } from "@/lib/format";

// The QR code on a certificate links here. Never indexed: results are about a person.
export const metadata: Metadata = { robots: { index: false, follow: false } };

export default function VerifyResultPage({ params }: PageProps<"/[lang]/verify/[code]">) {
  return (
    <Suspense fallback={<div className="min-h-[36rem]" aria-busy="true" />}>
      <VerifyResultContent params={params} />
    </Suspense>
  );
}

async function VerifyResultContent({ params }: Pick<PageProps<"/[lang]/verify/[code]">, "params">) {
  const { lang, code } = await params;
  if (!isLocale(lang)) notFound();
  const dict = await getDictionary(lang);
  const normalized = normalizeCode(decodeURIComponent(code));

  return (
    <div className="mx-auto min-h-[36rem] max-w-2xl px-5 py-14 sm:px-8 sm:py-20">
      <p className="text-sm font-semibold uppercase tracking-wider text-brand-700">{dict.verify.eyebrow}</p>
      <h1 className="mt-3 text-4xl font-semibold tracking-tight">{dict.verify.title}</h1>
      <p className="mt-3 font-mono text-lg text-stone-600">{normalized}</p>
      <div className="mt-8">
        {CERTIFICATE_CODE.test(normalized) ? (
          <Suspense fallback={<Notice>{dict.verify.loading}</Notice>}>
            <Result code={normalized} lang={lang} dict={dict} />
          </Suspense>
        ) : (
          <Notice tone="error">{dict.verify.invalidFormat}</Notice>
        )}
      </div>
      <Link href={`/${lang}/verify`} className="mt-8 inline-flex min-h-11 items-center font-semibold text-brand-700 hover:underline">
        {dict.verify.another}
      </Link>
    </div>
  );
}

async function Result({ code, lang, dict }: { code: string; lang: Locale; dict: Dictionary }) {
  const v = dict.verify;
  let cert;
  try {
    cert = await verifyCertificate(code, lang);
  } catch {
    return <Notice tone="error">{v.error}</Notice>;
  }
  if (!cert) return <Notice tone="error">{v.notFound}</Notice>;

  const tone =
    cert.status === "valid"
      ? "border-emerald-200 bg-emerald-50 text-emerald-800"
      : cert.status === "expired"
        ? "border-amber-200 bg-amber-50 text-amber-800"
        : "border-red-200 bg-red-50 text-red-800";

  return (
    <div className="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
      <p className={`border-b px-6 py-4 text-xl font-semibold ${tone}`} data-status={cert.status}>
        {v.status[cert.status]}
      </p>
      <dl className="grid grid-cols-[auto_1fr] gap-x-8 gap-y-4 px-6 py-6">
        <dt className="text-stone-600">{v.holder}</dt>
        <dd className="font-medium">{cert.holder_name ?? "—"}</dd>
        <dt className="text-stone-600">{v.course}</dt>
        <dd>{cert.course}</dd>
        <dt className="text-stone-600">{v.level}</dt>
        <dd>{dict.courses.levels[cert.level]}</dd>
        <dt className="text-stone-600">{v.issued}</dt>
        <dd>{date(cert.issued_at, lang)}</dd>
        <dt className="text-stone-600">{v.expires}</dt>
        <dd>{cert.expires_at ? date(cert.expires_at, lang) : v.never}</dd>
      </dl>
    </div>
  );
}
