import Link from "next/link";
import type { ReactNode } from "react";
import { Icon, type IconName } from "./icon";

export function Container({ children, className = "" }: { children: ReactNode; className?: string }) {
  return <div className={`mx-auto w-full max-w-6xl px-5 sm:px-8 ${className}`}>{children}</div>;
}

export function Section({
  children,
  tone = "plain",
  className = "",
  labelledBy,
}: {
  children: ReactNode;
  tone?: "plain" | "white" | "brand" | "dark";
  className?: string;
  labelledBy?: string;
}) {
  const tones = {
    plain: "",
    white: "bg-white border-y border-stone-200/70",
    brand: "bg-brand-50",
    dark: "bg-brand-950 text-white",
  };
  return (
    <section aria-labelledby={labelledBy} className={`py-16 sm:py-24 ${tones[tone]} ${className}`}>
      <Container>{children}</Container>
    </section>
  );
}

export function SectionHeading({
  id,
  eyebrow,
  title,
  lead,
  center = false,
  invert = false,
}: {
  id?: string;
  eyebrow?: string;
  title: string;
  lead?: string;
  center?: boolean;
  invert?: boolean;
}) {
  return (
    <div className={`max-w-2xl ${center ? "mx-auto text-center" : ""}`}>
      {eyebrow && (
        <p className={`text-sm font-semibold uppercase tracking-wider ${invert ? "text-brand-200" : "text-brand-700"}`}>
          {eyebrow}
        </p>
      )}
      <h2 id={id} className="mt-2 text-balance text-3xl font-semibold tracking-tight sm:text-4xl">
        {title}
      </h2>
      {lead && (
        <p className={`mt-4 text-pretty text-lg leading-relaxed ${invert ? "text-brand-100" : "text-stone-600"}`}>{lead}</p>
      )}
    </div>
  );
}

export function ButtonLink({
  href,
  children,
  variant = "primary",
  icon,
}: {
  href: string;
  children: ReactNode;
  variant?: "primary" | "secondary" | "light";
  icon?: IconName;
}) {
  const styles = {
    primary: "bg-brand-700 text-white hover:bg-brand-800 shadow-sm",
    secondary: "border border-stone-300 bg-white text-stone-900 hover:border-stone-500",
    light: "bg-white text-brand-900 hover:bg-brand-50",
  };
  const external = href.startsWith("http") || href.startsWith("mailto:") || href.startsWith("tel:");
  const className = `inline-flex min-h-12 items-center justify-center gap-2 rounded-xl px-5 py-3 text-base font-semibold transition-colors ${styles[variant]}`;
  const content = (
    <>
      {children}
      {icon && <Icon name={icon} className="h-5 w-5" />}
    </>
  );
  return external ? (
    <a href={href} className={className}>
      {content}
    </a>
  ) : (
    <Link href={href} className={className}>
      {content}
    </Link>
  );
}

/** Top of an inner page: eyebrow, h1 and lead, with optional actions. */
export function PageHero({
  eyebrow,
  title,
  lead,
  children,
  aside,
}: {
  eyebrow: string;
  title: string;
  lead: string;
  children?: ReactNode;
  aside?: ReactNode;
}) {
  return (
    <section className="relative overflow-hidden border-b border-stone-200/70 bg-gradient-to-b from-brand-50 to-[#fbfbf9]">
      <Container className={`py-14 sm:py-20 ${aside ? "grid items-center gap-12 lg:grid-cols-[1.15fr_1fr]" : ""}`}>
        <div className="max-w-3xl">
          <p className="text-sm font-semibold uppercase tracking-wider text-brand-700">{eyebrow}</p>
          <h1 className="mt-3 text-balance text-4xl font-semibold leading-tight tracking-tight text-stone-900 sm:text-5xl">
            {title}
          </h1>
          <p className="mt-5 text-pretty text-lg leading-relaxed text-stone-700 sm:text-xl">{lead}</p>
          {children && <div className="mt-8 flex flex-wrap items-center gap-3">{children}</div>}
        </div>
        {aside}
      </Container>
    </section>
  );
}

export function FeatureGrid({
  items,
  icons,
  columns = 3,
}: {
  items: { title: string; body: string }[];
  icons?: IconName[];
  columns?: 2 | 3 | 4;
}) {
  const cols = { 2: "sm:grid-cols-2", 3: "sm:grid-cols-2 lg:grid-cols-3", 4: "sm:grid-cols-2 lg:grid-cols-4" };
  return (
    <ul className={`mt-10 grid gap-5 ${cols[columns]}`}>
      {items.map((item, i) => (
        <li key={item.title} className="rounded-2xl border border-stone-200 bg-white p-6">
          {icons?.[i] && (
            <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
              <Icon name={icons[i]} className="h-6 w-6" />
            </span>
          )}
          <h3 className={`${icons?.[i] ? "mt-4" : ""} text-lg font-semibold`}>{item.title}</h3>
          <p className="mt-2 leading-relaxed text-stone-600">{item.body}</p>
        </li>
      ))}
    </ul>
  );
}

/** Numbered steps on a vertical timeline. */
export function Timeline({ items, numbers }: { items: { title: string; body: string }[]; numbers: string[] }) {
  return (
    <ol className="mt-10 space-y-0">
      {items.map((item, i) => (
        <li key={item.title} className="relative flex gap-5 pb-8 last:pb-0">
          {i < items.length - 1 && <span aria-hidden="true" className="absolute left-5 top-11 h-[calc(100%-2.75rem)] w-px bg-brand-200" />}
          <span className="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-700 font-semibold text-white">
            {numbers[i]}
          </span>
          <div className="pt-1.5">
            <h3 className="text-lg font-semibold">{item.title}</h3>
            <p className="mt-1.5 max-w-2xl leading-relaxed text-stone-600">{item.body}</p>
          </div>
        </li>
      ))}
    </ol>
  );
}

export function CheckList({ items, className = "" }: { items: string[]; className?: string }) {
  return (
    <ul className={`space-y-3 ${className}`}>
      {items.map((item) => (
        <li key={item} className="flex gap-3 leading-relaxed">
          <span className="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-800">
            <Icon name="check" className="h-4 w-4" />
          </span>
          <span>{item}</span>
        </li>
      ))}
    </ul>
  );
}

/** Native disclosure widgets: keyboard and screen reader friendly with no JavaScript. */
export function Faq({ items }: { items: { q: string; a: string }[] }) {
  return (
    <div className="mt-10 divide-y divide-stone-200 rounded-2xl border border-stone-200 bg-white">
      {items.map((item) => (
        <details key={item.q} className="group px-6 py-1">
          <summary className="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 py-3 text-lg font-medium [&::-webkit-details-marker]:hidden">
            {item.q}
            <span aria-hidden="true" className="text-2xl leading-none text-brand-700 transition-transform group-open:rotate-45">
              +
            </span>
          </summary>
          <p className="pb-5 leading-relaxed text-stone-600">{item.a}</p>
        </details>
      ))}
    </div>
  );
}

export function Callout({
  title,
  children,
  tone = "info",
}: {
  title: string;
  children: ReactNode;
  tone?: "info" | "warning";
}) {
  const styles =
    tone === "warning"
      ? { box: "border-amber-300 bg-amber-50 text-amber-950", icon: "text-amber-700", name: "alert" as const }
      : { box: "border-brand-200 bg-brand-50 text-brand-950", icon: "text-brand-700", name: "shield" as const };
  return (
    <aside className={`flex gap-4 rounded-2xl border p-6 ${styles.box}`}>
      <Icon name={styles.name} className={`mt-0.5 h-6 w-6 shrink-0 ${styles.icon}`} />
      <div>
        <p className="font-semibold">{title}</p>
        <div className="mt-1.5 leading-relaxed">{children}</div>
      </div>
    </aside>
  );
}

export function CtaBand({ title, body, children }: { title: string; body: string; children: ReactNode }) {
  return (
    <section className="py-16 sm:py-20">
      <Container>
        <div className="relative overflow-hidden rounded-3xl bg-brand-900 px-6 py-12 text-white sm:px-12 sm:py-14">
          <div aria-hidden="true" className="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-700/60" />
          <div aria-hidden="true" className="absolute -bottom-32 right-24 h-64 w-64 rounded-full bg-brand-800" />
          <div className="relative max-w-2xl">
            <h2 className="text-balance text-3xl font-semibold tracking-tight">{title}</h2>
            <p className="mt-3 text-lg leading-relaxed text-brand-100">{body}</p>
            <div className="mt-8 flex flex-wrap gap-3">{children}</div>
          </div>
        </div>
      </Container>
    </section>
  );
}
