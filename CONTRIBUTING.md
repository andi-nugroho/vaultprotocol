# Contributing to VAULTPROTOCOL

First off, thank you for considering contributing to VaultProtocol! It's people like you that make it such a great system.

## Where do I go from here?

If you've noticed a bug or have a feature request, make sure to check our [Issues](../../issues) to see if it has already been reported. If not, open a new issue.

## Fork & create a branch

If this is something you think you can fix, then fork VaultProtocol and create a branch with a descriptive name.

A good branch name would be (where issue #325 is the ticket you're working on):

```sh
git checkout -b 325-add-new-encryption-feature
```

## Get the test suite running

Make sure you have Node.js and `pnpm` installed.

```sh
pnpm install
pnpm lint
```

Ensure all linting checks pass before making your changes.

## Implement your fix or feature

At this point, you're ready to make your changes! Feel free to ask for help; everyone is a beginner at first.

## Make a Pull Request

At this point, you should switch back to your master branch and make sure it's up to date with VaultProtocol's master branch:

```sh
git remote add upstream https://github.com/andi-nugroho/vaultprotocol.git
git checkout main
git pull upstream main
```

Then update your feature branch from your local copy of main, and push it!

```sh
git checkout 325-add-new-encryption-feature
git rebase main
git push --set-upstream origin 325-add-new-encryption-feature
```

Finally, go to GitHub and make a Pull Request.

## Keeping your Pull Request updated

If a maintainer asks you to "rebase" your PR, they're saying that a lot of code has changed, and that you need to update your branch so it's easier to merge.

## Guidelines

- We use [Tailwind CSS](https://tailwindcss.com/) for styling. Avoid writing custom CSS unless absolutely necessary.
- Follow the established architecture and coding style.
- As a zero-knowledge protocol, **all data must be encrypted client-side**. Do not commit any code that sends unencrypted plain text data to the server.
