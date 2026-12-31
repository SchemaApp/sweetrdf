import os
import sys
import json

# Define the mandatory label rules
REQUIRED_PRIMARY_LABELS = {"Bug", "Dev Bug"}
REQUIRED_SECONDARY_LABELS = {
    "BPM 1. Coding Error",
    "BPM 2. Missing Code",
    "BPM 3. Requirements Deficiency",
    "BPM 4. External Change",
}
MANDATORY_LABELS = {
    "Major Redesign",
    "Enhancement",
    "Bug",
    "Dev Bug",
    "dependencies",
    "Refactoring",
    "Chore",
}

def main():
    # Read PR event payload
    with open(os.getenv('GITHUB_EVENT_PATH'), 'r') as f:
        event_data = json.load(f)

    labels = {label['name'] for label in event_data['pull_request']['labels']}

    print(f"Pull Request Labels: {labels}")

    # Check if at least one mandatory label is present
    if not (MANDATORY_LABELS & labels):
        print(
            f"Error: One of these labels must be added to the PR: {', '.join(MANDATORY_LABELS)}"
        )
        sys.exit(1)

    # Check if a primary label exists and enforce secondary label rules
    if REQUIRED_PRIMARY_LABELS & labels:
        # Ensure at least one secondary label is applied
        if not (REQUIRED_SECONDARY_LABELS & labels):
            print(
                f"Error: One of these labels must be added when {', '.join(REQUIRED_PRIMARY_LABELS)} is present: "
                f"{', '.join(REQUIRED_SECONDARY_LABELS)}"
            )
            sys.exit(1)

    print("All label checks passed.")
    sys.exit(0)

if __name__ == "__main__":
    main()
