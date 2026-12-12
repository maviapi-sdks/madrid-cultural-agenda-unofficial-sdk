# Madrid Cultural Agenda Unofficial SDK

Unofficial **Madrid Cultural Agenda API** client for Python, JavaScript/TypeScript, Go, PHP, Ruby, Java and C#. Madrid city council's cultural agenda: theatre, music, exhibitions, workshops, kids' activities and more in municipal venues, filtered by a date window, with venue, schedule, price and free flag.

- **1 endpoint**, each returning JSON, with one method per endpoint in every language.
- **Works with no setup.** With no key, a client uses a shared demo key (30 requests a minute and 300 a day per network).
- **Your own key lifts the limit.** [Create a free key](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda): a 7-day trial with 5,000 credits, no card.
- **Kept working.** The API is hosted by [maviapi](https://maviapi.com/apis/madrid-cultural-agenda?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda), which monitors it and repairs it when the website changes.

> This project is not affiliated with, endorsed by or sponsored by Madrid Cultural Agenda (datos.madrid.es). All trademarks belong to their owners.

## Quick start

### Python

```bash
pip install "git+https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk#subdirectory=python"
```

```python
from madrid_cultural_agenda_sdk import MadridCulturalAgendaClient

client = MadridCulturalAgendaClient()  # or MadridCulturalAgendaClient("mvk_live_...")
result = client.events(days=7)
print(result)
```

### JavaScript / TypeScript

```bash
npm install github:maviapi-sdks/madrid-cultural-agenda-unofficial-sdk
```

```javascript
import { MadridCulturalAgendaClient } from "madrid-cultural-agenda-unofficial-sdk";

const client = new MadridCulturalAgendaClient(); // or new MadridCulturalAgendaClient({ apiKey: "mvk_live_..." })
const result = await client.events({ days: 7 });
console.log(result);
```

### Go

```bash
go get github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk
```

```go
package main

import (
	"context"
	"fmt"
	"log"

	madridculturalagenda "github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk"
)

func main() {
	client := madridculturalagenda.New("") // or madridculturalagenda.New("mvk_live_...")
	result, err := client.Events(context.Background(), madridculturalagenda.Params{"days": 7})
	if err != nil {
		log.Fatal(err)
	}
	fmt.Println(string(result))
}
```

### PHP

```bash
composer config repositories.madrid-cultural-agenda-unofficial-sdk vcs https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk
composer require maviapi-sdks/madrid-cultural-agenda-unofficial-sdk:dev-main
```

```php
<?php

require 'vendor/autoload.php';

use MadridCulturalAgendaSdk\MadridCulturalAgendaClient;

$client = new MadridCulturalAgendaClient(); // or new MadridCulturalAgendaClient('mvk_live_...')
$result = $client->events(days: 7);
print_r($result);
```

### Ruby

```ruby
# Gemfile
gem "madrid_cultural_agenda_sdk", git: "https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk", branch: "main"
```

```ruby
require "madrid_cultural_agenda_sdk"

client = MadridCulturalAgendaSdk::Client.new # or MadridCulturalAgendaSdk::Client.new(api_key: "mvk_live_...")
result = client.events(days: 7)
puts result
```

### Java

```xml
<!-- pom.xml: the JitPack repository, then the dependency -->
<repository>
  <id>jitpack.io</id>
  <url>https://jitpack.io</url>
</repository>

<dependency>
  <groupId>com.github.maviapi-sdks</groupId>
  <artifactId>madrid-cultural-agenda-unofficial-sdk</artifactId>
  <version>main-SNAPSHOT</version>
</dependency>
```

The client is one file with no dependencies, so you can also copy [`MadridCulturalAgendaClient.java`](java/src/main/java/com/maviapi/madridculturalagenda/MadridCulturalAgendaClient.java) into your project.

```java
import com.maviapi.madridculturalagenda.MadridCulturalAgendaClient;
import java.util.Map;

public class Example {
    public static void main(String[] args) {
        MadridCulturalAgendaClient client = new MadridCulturalAgendaClient(); // or new MadridCulturalAgendaClient("mvk_live_...")
        String json = client.events(Map.of("days", 7));
        System.out.println(json);
    }
}
```

### C#

```bash
git clone https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk
dotnet add reference madrid-cultural-agenda-unofficial-sdk/csharp/MadridCulturalAgendaSdk.csproj
```

The client is one file with no dependencies, so you can also copy [`MadridCulturalAgendaClient.cs`](csharp/MadridCulturalAgendaClient.cs) into your project.

```csharp
using MadridCulturalAgendaSdk;

var client = new MadridCulturalAgendaClient(); // or new MadridCulturalAgendaClient("mvk_live_...")
var result = await client.EventsAsync(new Dictionary<string, object?> { ["days"] = 7 });
Console.WriteLine(result);
```

## Endpoints

| Endpoint | What it returns | Credits per call |
|---|---|---|
| [`GET /events`](#get-events) | Cultural events of Madrid's city agenda whose date range overlaps a window, ordered by start date then id, in pages. | 5 |

Try each one in the browser on the [Madrid Cultural Agenda API page](https://maviapi.com/apis/madrid-cultural-agenda?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda).

## Authentication

A client takes the key you give it. With none, it reads the `MAVIAPI_API_KEY` environment variable, and then uses the shared demo key (30 requests a minute and 300 a day per network). To get your own, [sign up](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda) and create a key on the [keys page](https://maviapi.com/dashboard/keys). A successful request uses the credits its endpoint lists; a failed request is free. Plans are on the [pricing page](https://maviapi.com/pricing?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda).

## Errors

A request the API answers with an error status raises an `ApiError` (in Go, returns an `*Error`) with the HTTP status, a machine-readable code and a message. In Java it carries the status and the response body.

| Status | Code | Meaning |
|---|---|---|
| 400 | `bad_request` | A parameter is missing or cannot be used (`bad_request`), or, with the `x-maviapi-strict: 1` request header, a query param the operation does not take was sent (`unknown_param`, with the names in `params`). |
| 401 | `missing_api_key` | No API key was sent, or the key is invalid or revoked (`missing_api_key`, `invalid_api_key`). |
| 402 | `credit_limit_reached` | The plan's credits for this period are used up. |
| 403 | `account_banned` | The account that owns the key is suspended. |
| 429 | `rate_limited` | Too many requests for this key (`rate_limited`), or too many at once for its plan (`concurrency_limited`). Wait the number of seconds in `Retry-After`. |
| 502 | `scrape_failed` | The source site could not be read this time. Retrying later usually works. |

## Endpoint reference

Base URL: `https://api.maviapi.com/v1/sites/madrid-cultural-agenda`. API version 2026-12-02. The same contract is in [`openapi.json`](openapi.json).

### `GET /events`

Cultural events of Madrid's city agenda whose date range overlaps a window, ordered by start date then id, in pages.

Events already running when the window starts are included. Also returns the total for the query, the page count and whether another page exists. The city publishes its agenda about 100 days ahead, so windows further out return only what it already lists.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `events` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Events` (Go) · `EventsAsync` (C#)

Parameters:

- `days` (integer, optional): window from today (Madrid time) through today + days; 0 = today only. Ignored when from or to is given. Example: `7`.
- `page` (integer, optional): page number, from 1. Example: `1`.
- `page_size` (integer, optional): events per page, 1 to 200 (default 50). Example: `50`.
- `category` (string, optional): activity type, a top-level type (includes its subtypes) or a subtype such as Musica/Flamenco. Case and accents do not matter. An unknown type is an error listing the known ones.
- `from` (string, optional): window start date YYYY-MM-DD; overrides days. Alone, the window is that single day.
- `to` (string, optional): window end date YYYY-MM-DD, inclusive. Without from, the window starts today.
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "data": {
    "total": 574,
    "page": 1,
    "page_size": 50,
    "pages": 12,
    "has_more": true,
    "from": "2026-11-27",
    "to": "2026-12-04",
    "category": null,
    "events": [
      {
        "id": "50450293",
        "url": "https://www.madrid.es/sites/v/index.jsp?vgnextchannel=ca9671ee4a9eb410VgnVCM100000171f5a0aRCRD&vgnextoid=469aeab2c5e31a10VgnVCM200000f921e388RCRD",
        "title": "RESIDENCIAS PARA ARTISTAS VISUALES",
        "description": null,
        "start": "2020-01-01",
        "end": "2030-12-31",
        "start_date": "2020-01-01",
        "end_date": "2030-12-31",
        "time": null,
        "recurrence": null,
        "venue": {
          "name": "Matadero Madrid",
          "address": "PLAZA LEGAZPI 8, 28045 MADRID",
          "postal_code": "28045",
          "district": "Arganzuela",
          "neighborhood": "Chopera",
          "lat": 40.39130985242181,
          "lng": -3.6958028442054074
        },
        "price": {
          "min": null,
          "max": null,
          "currency": null,
          "text": null
        },
        "free": false,
        "category": null,
        "audience": null,
        "long_running": true,
        "organizer": "Matadero Madrid"
      }
    ],
    "pagination": {
      "count": 50,
      "has_more": true,
      "next_cursor": "WzEsIjBlNzgzMjc4IixudWxsLDAseyJwYWdlIjoyfV0"
    },
    "fetched_at": "2026-11-27T09:58:18.795Z",
    "age": 0
  },
  "cached": null,
  "source": null,
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

## More

- [Madrid Cultural Agenda API page](https://maviapi.com/apis/madrid-cultural-agenda?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda): live examples and the changelog.
- [OpenAPI document](https://api.maviapi.com/v1/apis/madrid-cultural-agenda/openapi.json) and [Postman collection](https://api.maviapi.com/v1/apis/madrid-cultural-agenda/postman.json).
- [maviapi MCP server](https://maviapi.com/docs#mcp): the same API as tools for Claude, Cursor and other AI agents.
- [All maviapi APIs](https://maviapi.com/apis?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda). Need a website that is not there? [Ask for it](https://maviapi.com/?utm_source=github&utm_medium=readme&utm_campaign=sdk-madrid-cultural-agenda) and get an API for it.

Other unofficial SDKs: [A101](https://github.com/maviapi-sdks/a101-unofficial-sdk) · [Airbnb](https://github.com/maviapi-sdks/airbnb-unofficial-sdk) · [Amazon Türkiye](https://github.com/maviapi-sdks/amazon-tr-unofficial-sdk) · [Booking.com](https://github.com/maviapi-sdks/booking-unofficial-sdk) · [Brave Search](https://github.com/maviapi-sdks/search-brave-unofficial-sdk) · [Bubilet](https://github.com/maviapi-sdks/bubilet-unofficial-sdk) · [FlightList](https://github.com/maviapi-sdks/flightlist-unofficial-sdk) · [GetYourGuide](https://github.com/maviapi-sdks/getyourguide-unofficial-sdk) · [Google Maps](https://github.com/maviapi-sdks/google-maps-unofficial-sdk) · [Google Search](https://github.com/maviapi-sdks/google-search-unofficial-sdk) · [Hepsiburada](https://github.com/maviapi-sdks/hepsiburada-unofficial-sdk) · [Hürriyet](https://github.com/maviapi-sdks/hurriyet-unofficial-sdk) · [Instagram](https://github.com/maviapi-sdks/instagram-unofficial-sdk) · [Kiwi.com](https://github.com/maviapi-sdks/kiwi-unofficial-sdk) · [MarineTraffic](https://github.com/maviapi-sdks/marinetraffic-unofficial-sdk) · [Speedtest](https://github.com/maviapi-sdks/speedtest-unofficial-sdk) · [Trainline](https://github.com/maviapi-sdks/trainline-unofficial-sdk) · [Trendyol](https://github.com/maviapi-sdks/trendyol-unofficial-sdk) · [Tripadvisor](https://github.com/maviapi-sdks/tripadvisor-unofficial-sdk) · [Yemeksepeti](https://github.com/maviapi-sdks/yemeksepeti-unofficial-sdk) · [YouTube](https://github.com/maviapi-sdks/youtube-unofficial-sdk)

## License

MIT. See [LICENSE](LICENSE).
