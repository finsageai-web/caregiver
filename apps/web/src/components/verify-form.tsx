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
      <label htmlFor="code" className="text-sm font-medium">
        {labels.label}
      </label>
      <div className="flex gap-2">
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
          className="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 font-mono uppercase tracking-wider outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100"
        />
        <button type="submit" className="shrink-0 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-700">
          {labels.submit}
        </button>
      </div>
      {error && (
        <p id="code-error" className="text-sm text-red-700">
          {error}
        </p>
      )}
    </form>
  );
}
