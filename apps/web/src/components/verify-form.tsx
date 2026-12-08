"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { CERTIFICATE_CODE, normalizeCode } from "@/lib/format";

export function VerifyForm({
  lang,
  initial = "",
  labels,
}: {
  lang: string;
  initial?: string;
  labels: { label: string; submit: string; invalidFormat: string };
}) {
  const router = useRouter();
  const [code, setCode] = useState(initial);
  const [error, setError] = useState<string | null>(null);

  return (
    <form
      className="flex flex-col gap-2"
      onSubmit={(e) => {
        e.preventDefault();
        const value = normalizeCode(code);
        if (!CERTIFICATE_CODE.test(value)) {
          setError(labels.invalidFormat);
          return;
        }
        setError(null);
        router.push(`/${lang}/verify/${value}`);
      }}
    >
      <label htmlFor="code" className="font-medium">
        {labels.label}
      </label>
      <div className="flex flex-col gap-3 sm:flex-row">
        <input
          id="code"
          name="code"
          value={code}
          onChange={(e) => setCode(e.target.value)}
          placeholder="CG-XXXX-XXXX"
          autoComplete="off"
          spellCheck={false}
          aria-invalid={error ? true : undefined}
          aria-describedby={error ? "code-error" : undefined}
          className="min-h-12 w-full rounded-xl border border-stone-300 bg-white px-4 font-mono text-lg uppercase tracking-wider outline-none placeholder:text-stone-500 focus:border-brand-600 focus:ring-4 focus:ring-brand-100"
        />
        <button type="submit" className="min-h-12 shrink-0 rounded-xl bg-brand-700 px-6 font-semibold text-white hover:bg-brand-800">
          {labels.submit}
        </button>
      </div>
      {error && (
        <p id="code-error" role="alert" className="text-red-700">
          {error}
        </p>
      )}
    </form>
  );
}
