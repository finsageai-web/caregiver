import { afterEach, describe, expect, it, vi } from "vitest";
import { getCourse, listCourses, verifyCertificate } from "./api";

const json = (status: number, body: unknown) =>
  vi.fn(async () => new Response(JSON.stringify(body), { status, headers: { "content-type": "application/json" } }));

afterEach(() => vi.unstubAllEnvs());

describe("api client", () => {
  it("sends the page language and reads data", async () => {
    vi.stubEnv("API_URL", "https://api.example.test/");
    const fetcher = json(200, { data: [{ slug: "a" }] });

    const courses = await listCourses("bn", fetcher as unknown as typeof fetch);

    expect(courses).toEqual([{ slug: "a" }]);
    const [url, init] = fetcher.mock.calls[0] as unknown as [string, RequestInit];
    expect(url).toBe("https://api.example.test/api/v1/courses");
    expect((init.headers as Record<string, string>)["Accept-Language"]).toBe("bn");
  });

  it("returns null for unknown courses and certificates", async () => {
    const fetcher = json(404, { message: "Not found" }) as unknown as typeof fetch;
    expect(await getCourse("nope", "en", fetcher)).toBeNull();
    expect(await verifyCertificate("CG-2222-2222", "en", fetcher)).toBeNull();
  });

  it("throws on server errors so the page can show an error", async () => {
    await expect(listCourses("en", json(500, {}) as unknown as typeof fetch)).rejects.toThrow("500");
  });
});
