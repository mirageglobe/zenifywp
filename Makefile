
# === Configuration ===

# Reference: https://www.gnu.org/software/make/manual/html_node/Standard-Targets.html
# Use $$ for escaping variables
# Use - to ignore errors
# Use @ to suppressed command echoing

.DEFAULT_GOAL := help
.ONESHELL:
SHELL := /bin/bash

# === Variables ===

PORT := 8888
TEST_PORT := 8889
IP_ADDR := $(shell ipconfig getifaddr en0 2>/dev/null || echo "unknown")

# === Targets ===

.PHONY: all clean help env build test deploy run wp-up wp-stop wp-clean wp-sh wp-logs wp-check wp-test

##@ Development

env: ## Prime environment and check dependencies
	@echo ":: Checking environment dependencies ::"
	@command -v docker || echo "Error: docker is missing"
	@command -v npx || echo "Error: npx is missing"
	@command -v shellcheck || echo "Warning: shellcheck is missing"
	@command -v bats || echo "Warning: bats-core is missing"
	@echo ":: Environment check complete ::"

package: ## Package the theme into a zip file for distribution
	@echo ":: Packaging theme ::"
	@mkdir -p dist
	@cd src && zip -r ../dist/zenifywp.zip zenifywp -x "*.DS_Store" "*.git*" "*__MACOSX*"
	@echo ":: Package created at dist/zenifywp.zip ::"

build: ## Build project components (alias for package)
	@$(MAKE) package

test: ## Run tests (bats and shellcheck)
	@echo ":: Running tests ::"
	-bats -r test/*
	-shellcheck src/*.sh
	@echo ":: Testing complete ::"

clean: ## Clean up temporary files and logs
	@echo ":: Cleaning up ::"
	rm -rf *.tmp *.log *.bak
	@echo ":: Cleanup complete ::"

##@ WordPress Environment (wp-env)

wp-up: ## Start the wp-env environment and show URLs
	@echo ":: Starting wp-env ::"
	@npx @wordpress/env start
	@echo ""
	@echo -e "\033[1;32m\033[1m✔ WordPress is ready!\033[0m"
	@echo -e "  - \033[36mLocal URL:\033[0m    http://localhost:$(PORT)"
	@echo -e "  - \033[36mNetwork URL:\033[0m  http://$(IP_ADDR):$(PORT)"
	@echo -e "  - \033[36mTest Site:\033[0m    http://localhost:$(TEST_PORT)"
	@echo -e "  - \033[36mDashboard:\033[0m    http://localhost:$(PORT)/wp-admin"
	@echo -e "  - \033[36mCredentials:\033[0m  admin / password"

wp-stop: ## Stop the wp-env environment
	@echo ":: Stopping wp-env ::"
	@npx @wordpress/env stop

wp-logs: ## Tail WordPress logs
	@echo ":: Tailing WordPress logs ::"
	@npx @wordpress/env run cli tail -f wp-content/debug.log

wp-sh: ## Access the WordPress CLI shell
	@echo ":: Entering WordPress CLI shell ::"
	@npx @wordpress/env run cli bash

wp-clean: ## Reset the wp-env environment (CAUTION: destroys data)
	@echo ":: Resetting wp-env ::"
	@npx @wordpress/env clean-all

wp-check: ## Run theme check inside wp-env
	@echo ":: Running Theme Check ::"
	@npx @wordpress/env run cli wp theme check $(shell basename $(PWD))

wp-test: ## Verify the wp-env environment and connectivity
	@echo ":: Verifying wp-env ::"
	@command -v docker >/dev/null 2>&1 || { echo "Error: Docker is not installed"; exit 1; }
	@command -v npx >/dev/null 2>&1 || { echo "Error: NPX is not installed"; exit 1; }
	@npx @wordpress/env --version >/dev/null 2>&1 || { echo "Error: wp-env is not working"; exit 1; }
	@echo ":: Checking site connectivity ::"
	@curl -s -I http://localhost:$(PORT) | grep "200 OK" >/dev/null 2>&1 || echo "Warning: Site may not be running (no 200 OK from localhost:$(PORT))"
	@echo ":: Environment verification complete ::"
	@$(MAKE) wp-up --no-print-directory

##@ Helpers

help: ## Display this help menu
	@awk 'BEGIN { FS = ":.*##"; printf "\nUsage:\n  make \033[36m<target>\033[0m\n"; } \
		/^[a-zA-Z0-9_-]+:.*?##/ { printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2; } \
		/^##@/ { printf "\n\033[1m%s\033[0m\n", substr($$0, 5); } \
		END { printf "\n"; }' $(MAKEFILE_LIST)
