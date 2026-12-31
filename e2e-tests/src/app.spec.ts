import { createHash, randomBytes } from "node:crypto"
import { expect, test } from "./fixtures"
import { loginAtSsp } from "./login-helpers"

const oidc = "https://foreningenbs.no/simplesaml/module.php/oidc"
const redirectUri = "no.foreningenbs.app://login"

test("can sign in from the mobile app", { tag: ["@intern", "@simplesamlphp"] }, async ({ page }) => {
  const verifier = randomBytes(32).toString("base64url")
  const redirect = page.waitForResponse((response) =>
    Boolean(response.headers()["location"]?.startsWith(redirectUri)),
  )
  await page.goto(
    `${oidc}/authorization?${new URLSearchParams({
      response_type: "code",
      client_id: "blindern-app",
      redirect_uri: redirectUri,
      scope: "openid offline_access",
      state: "state",
      code_challenge: createHash("sha256").update(verifier).digest("base64url"),
      code_challenge_method: "S256",
    })}`,
  )
  await loginAtSsp(page)
  const callback = new URL((await redirect).headers()["location"]!)

  // Plain fetch keeps the tokens out of the test report.
  const token = await fetch(`${oidc}/token`, {
    method: "POST",
    body: new URLSearchParams({
      grant_type: "authorization_code",
      client_id: "blindern-app",
      redirect_uri: redirectUri,
      code: callback.searchParams.get("code")!,
      code_verifier: verifier,
    }),
  })
  const { access_token, refresh_token } = await token.json()
  expect(Boolean(refresh_token)).toBe(true)

  // The test user is not a resident. Without a valid login it would be 401.
  for (const path of ["me", "laundry/mine"]) {
    const response = await fetch(`https://foreningenbs.no/intern/api/app/${path}`, {
      headers: { Authorization: `Bearer ${access_token}` },
    })
    expect(response.status, path).toBe(403)
  }
})
