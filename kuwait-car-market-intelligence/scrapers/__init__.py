"""Scraper registry: maps the `scraper:` key in sources.yaml to a class."""

from .opensooq import OpenSooqScraper
from .mg_kuwait import MGKuwaitScraper

REGISTRY = {
    "opensooq": OpenSooqScraper,
    "mg_kuwait": MGKuwaitScraper,
}


def get_scraper_class(name: str):
    if name not in REGISTRY:
        raise KeyError(
            f"Unknown scraper '{name}'. Registered: {sorted(REGISTRY)}. "
            f"Add your class to scrapers/__init__.py."
        )
    return REGISTRY[name]
