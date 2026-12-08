import "server-only";
import type { Locale } from "./config";
import en from "./dictionaries/en.json";

const dictionaries = {
  en: () => import("./dictionaries/en.json").then((m) => m.default),
  bn: () => import("./dictionaries/bn.json").then((m) => m.default),
};

export type Dictionary = typeof en;

export const getDictionary = async (locale: Locale): Promise<Dictionary> => dictionaries[locale]();
