"""Unofficial Madrid Cultural Agenda API client for Python.

Madrid city council's cultural agenda: theatre, music, exhibitions, workshops, kids' activities and more in municipal venues, filtered by a date window, with venue, schedule, price and free flag.

Not affiliated with Madrid Cultural Agenda. Endpoint reference: https://maviapi.com/apis/madrid-cultural-agenda
"""

from __future__ import annotations

import json
import os
import urllib.error
import urllib.parse
import urllib.request
from typing import Any, Dict, Optional

__version__ = "0.1.0"
__all__ = ["MadridCulturalAgendaClient", "ApiError", "DEMO_KEY"]

DEMO_KEY = "mvk_test_playground_5f3c1a8d"


class ApiError(Exception):
    """An error status answered by the API."""

    def __init__(self, status: int, code: str, message: str) -> None:
        super().__init__(f"{status} {code}: {message}")
        self.status = status
        self.code = code
        self.message = message


class MadridCulturalAgendaClient:
    """Madrid Cultural Agenda API client.

    With no api_key it uses the MAVIAPI_API_KEY environment variable, then the
    shared demo key.
    """

    def __init__(
        self,
        api_key: Optional[str] = None,
        *,
        base_url: Optional[str] = None,
        timeout: float = 120.0,
    ) -> None:
        self.api_key = api_key or os.environ.get("MAVIAPI_API_KEY") or DEMO_KEY
        root = base_url or os.environ.get("MAVIAPI_BASE_URL") or "https://api.maviapi.com"
        self.base_url = root.rstrip("/") + "/v1/sites/madrid-cultural-agenda"
        self.timeout = timeout

    def events(self, *, days: Optional[int] = None, page: Optional[int] = None, page_size: Optional[int] = None, category: Optional[str] = None, from_: Optional[str] = None, to: Optional[str] = None, max_age: Optional[int] = None) -> Dict[str, Any]:
        """
        Cultural events of Madrid's city agenda whose date range overlaps a window, ordered
        by start date then id, in pages.

        Events already running when the window starts are included. Also returns the total
        for the query, the page count and whether another page exists. The city publishes
        its agenda about 100 days ahead, so windows further out return only what it already
        lists.

        Each successful request uses 5 credits.

        An answer is kept up to 6 hours and given again to the same request; `age` (or the
        `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
        `max_age=0` to read the site now.

        Parameters:
          days (integer): window from today (Madrid time) through today + days; 0 = today
            only. Ignored when from or to is given
          page (integer): page number, from 1
          page_size (integer): events per page, 1 to 200 (default 50)
          category (string): activity type, a top-level type (includes its subtypes) or a
            subtype such as Musica/Flamenco. Case and accents do not matter. An unknown type
            is an error listing the known ones
          from_ (string): window start date YYYY-MM-DD; overrides days. Alone, the window
            is that single day
          to (string): window end date YYYY-MM-DD, inclusive. Without from, the window
            starts today
          max_age (integer): Serve a stored answer only when it was read at most this many
            seconds ago (0 to 86400); older, the site is read again. Without it a stored
            answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
            refresh=true. Any other value is 400 invalid_max_age
        """
        return self._get("/events", {"days": days, "page": page, "page_size": page_size, "category": category, "from": from_, "to": to, "max_age": max_age})

    def _get(self, path: str, params: Dict[str, Any]) -> Dict[str, Any]:
        query = {}
        for name, value in params.items():
            if value is None:
                continue
            text = str(value).lower() if isinstance(value, bool) else str(value)
            token = "{" + name + "}"
            if token in path:
                path = path.replace(token, urllib.parse.quote(text, safe=""))
            else:
                query[name] = text
        url = self.base_url + path + ("?" + urllib.parse.urlencode(query) if query else "")
        request = urllib.request.Request(
            url,
            headers={
                "Authorization": "Bearer " + self.api_key,
                "Accept": "application/json",
                "User-Agent": "madrid-cultural-agenda-unofficial-sdk/0.1.0 (python)",
            },
        )
        try:
            with urllib.request.urlopen(request, timeout=self.timeout) as response:
                return json.loads(response.read())
        except urllib.error.HTTPError as error:
            body = error.read().decode("utf-8", "replace")
            try:
                detail = json.loads(body)
            except ValueError:
                detail = None
            if not isinstance(detail, dict):
                detail = {}
            raise ApiError(
                error.code,
                str(detail.get("error", "http_error")),
                str(detail.get("message", body[:200])),
            ) from None
