import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { Container, PageHero } from "@/components/ui/blocks";
import { Icon, type IconName } from "@/components/ui/icon";
import { isLocale } from "@/i18n/config";
import { getDictionary } from "@/i18n/dictionaries";
import { pageMetadata } from "@/lib/seo";
import { site } from "@/lib/site";

export async function generateMetadata({ params }: PageProps<"/[lang]/contact">): Promise<Metadata> {
  const { lang } = await params;
  if (!isLocale(lang)) return {};
  const c = (await getDictionary(lang)).contact;
  return pageMetadata(lang, "/contact", c.metaTitle, c.metaDescription);
}

const topicIds = ["caregivers", "employers", "families", "partners"];
const topicIcons: IconName[] = ["users", "globe", "home", "hand"];

export default async function ContactPage({ params }: PageProps<"/[lang]/contact">) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const c = (await getDictionary(lang)).contact;
  const { email, phone, whatsapp, address, hours } = site.contact;

  const details: { icon: IconName; label: string; value: string; href?: string }[] = [];
  if (email) details.push({ icon: "mail", label: c.email, value: email, href: `mailto:${email}` });
  if (phone) details.push({ icon: "phone", label: c.phone, value: phone, href: `tel:${phone.replace(/\s/g, "")}` });
  if (whatsapp) details.push({ icon: "phone", label: c.whatsapp, value: whatsapp, href: `https://wa.me/${whatsapp.replace(/\D/g, "")}` });
  if (address) details.push({ icon: "pin", label: c.address, value: address[lang] });

  return (
    <>
      <PageHero eyebrow={c.eyebrow} title={c.title} lead={c.lead} />
      <Container className="grid gap-10 py-16 sm:py-20 lg:grid-cols-[1.5fr_1fr]">
        <ul className="grid gap-5 sm:grid-cols-2">
          {c.topics.map((topic, i) => (
            <li key={topic.title} id={topicIds[i]} className="flex scroll-mt-24 flex-col rounded-2xl border border-stone-200 bg-white p-7 target:border-brand-500 target:ring-2 target:ring-brand-200">
              <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                <Icon name={topicIcons[i]} className="h-6 w-6" />
              </span>
              <h2 className="mt-4 text-lg font-semibold">{topic.title}</h2>
              <p className="mt-2 flex-1 leading-relaxed text-stone-600">{topic.body}</p>
              {email && (
                <a
                  href={`mailto:${email}?subject=${encodeURIComponent(topic.subject)}`}
                  className="mt-5 inline-flex min-h-11 items-center gap-2 font-semibold text-brand-700 hover:underline"
                >
                  {c.write}
                  <Icon name="arrowRight" className="h-5 w-5" />
                </a>
              )}
            </li>
          ))}
        </ul>
        <aside aria-labelledby="details" className="self-start rounded-3xl bg-brand-900 p-8 text-white">
          <h2 id="details" className="text-xl font-semibold">
            {c.details}
          </h2>
          {details.length > 0 ? (
            <ul className="mt-6 space-y-5">
              {details.map((d) => (
                <li key={d.label} className="flex gap-4">
                  <Icon name={d.icon} className="mt-1 h-5 w-5 shrink-0 text-brand-200" />
                  <div>
                    <p className="text-sm text-brand-200">{d.label}</p>
                    <p className="mt-0.5 text-lg">
                      {d.href ? (
                        <a href={d.href} className="underline-offset-4 hover:underline">
                          {d.value}
                        </a>
                      ) : (
                        d.value
                      )}
                    </p>
                  </div>
                </li>
              ))}
            </ul>
          ) : (
            <p className="mt-4 leading-relaxed text-brand-100">{c.pending}</p>
          )}
          <div className="mt-6 flex gap-4 border-t border-brand-700 pt-6">
            <Icon name="clock" className="mt-1 h-5 w-5 shrink-0 text-brand-200" />
            <div>
              <p className="text-sm text-brand-200">{c.hours}</p>
              <p className="mt-0.5">{hours[lang]}</p>
            </div>
          </div>
        </aside>
      </Container>
    </>
  );
}
