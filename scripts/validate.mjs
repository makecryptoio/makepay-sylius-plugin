import { existsSync, readFileSync, readdirSync, statSync } from "node:fs";
import path from "node:path";

const root = process.cwd();
const requiredFiles = [
  "composer.json",
  "src/MakePaySyliusMakePayPlugin.php",
  "src/DependencyInjection/MakePaySyliusMakePayExtension.php",
  "src/Client/MakePayClient.php",
  "src/Action/CaptureAction.php",
  "src/Action/StatusAction.php",
  "src/Payum/MakePayGatewayFactory.php",
  "src/Form/Type/MakePayGatewayConfigurationType.php",
  "src/Controller/WebhookController.php",
  "config/services.yaml",
  "config/routes.yaml",
  "README.md",
  "CHANGELOG.md",
  "LICENSE",
  "SECURITY.md",
  "CONTRIBUTING.md",
  "docs/ROADMAP.md",
  "docs/REPOSITORY_PROTECTION.md",
  "docs/SYLIUS_CONTRACT.md"
];

const forbiddenPatterns = [
  new RegExp("Jo" + "zef\\s+Voj" + "tas", "i"),
  new RegExp("orange" + "btc", "i"),
  new RegExp("vc" + "p_[A-Za-z0-9]+"),
  new RegExp("sb" + "p_[A-Za-z0-9]+"),
  new RegExp("Payments" + "2025", "i")
];

function fail(message) {
  console.error(`validate: ${message}`);
  process.exitCode = 1;
}

for (const file of requiredFiles) {
  if (!existsSync(path.join(root, file))) {
    fail(`missing ${file}`);
  }
}

const composer = JSON.parse(readFileSync(path.join(root, "composer.json"), "utf8"));
if (composer.name !== "makepay/sylius-makepay-plugin") {
  fail("composer package name must be makepay/sylius-makepay-plugin");
}
if (composer.type !== "sylius-plugin") {
  fail("composer type must be sylius-plugin");
}
if (!composer.require?.["sylius/sylius"]?.includes("^2.0")) {
  fail("composer must declare Sylius 2.x compatibility");
}

const services = readFileSync(path.join(root, "config/services.yaml"), "utf8");
for (const expected of ["payum.gateway_factory_builder", "sylius.gateway_configuration_type", "factory: makepay"]) {
  if (!services.includes(expected)) {
    fail(`services.yaml missing ${expected}`);
  }
}

function listFiles(directory) {
  const files = [];
  for (const entry of readdirSync(directory)) {
    if ([".git", "vendor", "node_modules"].includes(entry)) {
      continue;
    }
    const absolute = path.join(directory, entry);
    const relative = path.relative(root, absolute);
    const stat = statSync(absolute);
    if (stat.isDirectory()) {
      files.push(...listFiles(absolute));
    } else {
      files.push(relative);
    }
  }
  return files;
}

for (const file of listFiles(root)) {
  const body = readFileSync(path.join(root, file), "utf8");
  for (const pattern of forbiddenPatterns) {
    if (pattern.test(body)) {
      fail(`${file} contains forbidden pattern ${pattern}`);
    }
  }
}

if (process.exitCode) {
  process.exit();
}

console.log("validate: Sylius plugin metadata and safety checks passed");
