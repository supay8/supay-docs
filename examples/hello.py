import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent.parent / "sdks"))



from python import Supay

client = Supay(
    base_url="http://localhost:8081",
    api_key="sup_test_59d9bb98_0a0ab27f13a238de194f434e59800d1b",
)

def main():
    print(client.system.health_check())

if __name__ == "__main__":
    main()