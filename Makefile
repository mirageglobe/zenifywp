
# === Configuration ===

# Reference: https://www.gnu.org/software/make/manual/html_node/Standard-Targets.html
# Use $$ for escaping variables
# Use - to ignore errors
# Use @ to suppressed command echoing

.DEFAULT_GOAL := help
.ONESHELL:
SHELL := /bin/bash

# === Targets ===

.PHONY: all clean help env build test deploy run wp-up wp-stop wp-clean wp-shell wp-check wp-test

##@ Development

env: ## Prime environment and check dependencies
	@echo ":: Checking environment dependencies ::"
	@command -v docker || echo "Error: docker is missing"
	@command -v npx || echo "Error: npx is missing"
	@command -v shellcheck || echo "Warning: shellcheck is missing"
	@command -v bats || echo "Warning: bats-core is missing"
	@echo ":: Environment check complete ::"

build: ## Build project components
	@echo ":: Building project ::"
	# Add specific build steps here if needed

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

wp-up: ## Start the wp-env environment
	@echo ":: Starting wp-env ::"
	npx @wordpress/env start

wp-stop: ## Stop the wp-env environment
	@echo ":: Stopping wp-env ::"
	npx @wordpress/env stop

wp-clean: ## Reset the wp-env environment (CAUTION: destroys data)
	@echo ":: Resetting wp-env ::"
	npx @wordpress/env clean-all

wp-shell: ## Access the wp-env shell
	@echo ":: Entering wp-env shell ::"
	npx @wordpress/env run cli bash

wp-check: ## Run theme check inside wp-env
	@echo ":: Running Theme Check ::"
	npx @wordpress/env run cli wp theme check $(shell basename $(PWD))

wp-test: ## Verify the wp-env environment and connectivity
	@echo ":: Verifying wp-env ::"
	@command -v docker >/dev/null 2>&1 || { echo "Error: Docker is not installed"; exit 1; }
	@command -v npx >/dev/null 2>&1 || { echo "Error: NPX is not installed"; exit 1; }
	@npx @wordpress/env --version >/dev/null 2>&1 || { echo "Error: wp-env is not working"; exit 1; }
	@echo ":: Checking site connectivity ::"
	@curl -s -I http://localhost:8888 | grep "200 OK" >/dev/null 2>&1 || echo "Warning: Site may not be running (no 200 OK from localhost:8888)"
	@echo ":: Environment verification complete ::"

##@ Helpers

help: ## Display this help menu
	@awk 'BEGIN { FS = ":.*##"; printf "\nUsage:\n  make \033[36m<target>\033[0m\n"; } \
		/^[a-zA-Z0-9_-]+:.*?##/ { printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2; } \
		/^##@/ { printf "\n\033[1m%s\033[0m\n", substr($$0, 5); } \
		END { printf "\n"; }' $(MAKEFILE_LIST)
