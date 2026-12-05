export declare const DEMO_KEY: string;

export interface ClientOptions {
  /** Your maviapi API key. Default: the MAVIAPI_API_KEY environment variable, then the shared demo key. */
  apiKey?: string;
  baseUrl?: string;
  /** Milliseconds. Default 120000. */
  timeout?: number;
  fetch?: typeof fetch;
}

/** An error status answered by the API. */
export declare class ApiError extends Error {
  status: number;
  code: string;
  constructor(status: number, code: string, message: string);
}

export interface EventsParams {
  /**
   * window from today (Madrid time) through today + days; 0 = today only. Ignored when
   * from or to is given
   */
  "days"?: number;
  /**
   * page number, from 1
   */
  "page"?: number;
  /**
   * events per page, 1 to 200 (default 50)
   */
  "page_size"?: number;
  /**
   * activity type, a top-level type (includes its subtypes) or a subtype such as
   * Musica/Flamenco. Case and accents do not matter. An unknown type is an error listing
   * the known ones
   */
  "category"?: string;
  /**
   * window start date YYYY-MM-DD; overrides days. Alone, the window is that single day
   */
  "from"?: string;
  /**
   * window end date YYYY-MM-DD, inclusive. Without from, the window starts today
   */
  "to"?: string;
  /**
   * Serve a stored answer only when it was read at most this many seconds ago (0 to
   * 86400); older, the site is read again. Without it a stored answer is served up to
   * the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value
   * is 400 invalid_max_age
   */
  "max_age"?: number;
}

export declare class MadridCulturalAgendaClient {
  constructor(options?: ClientOptions);
  request(path: string, params?: Record<string, unknown>, required?: string[]): Promise<Record<string, any>>;
  /**
   * Cultural events of Madrid's city agenda whose date range overlaps a window, ordered
   * by start date then id, in pages.
   *
   * Events already running when the window starts are included. Also returns the total
   * for the query, the page count and whether another page exists. The city publishes
   * its agenda about 100 days ahead, so windows further out return only what it already
   * lists.
   *
   * Each successful request uses 5 credits.
   *
   * An answer is kept up to 6 hours and given again to the same request; `age` (or the
   * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
   * `max_age=0` to read the site now.
   *
   * Parameters:
   *   days (integer): window from today (Madrid time) through today + days; 0 = today
   *     only. Ignored when from or to is given
   *   page (integer): page number, from 1
   *   page_size (integer): events per page, 1 to 200 (default 50)
   *   category (string): activity type, a top-level type (includes its subtypes) or a
   *     subtype such as Musica/Flamenco. Case and accents do not matter. An unknown type
   *     is an error listing the known ones
   *   from (string): window start date YYYY-MM-DD; overrides days. Alone, the window
   *     is that single day
   *   to (string): window end date YYYY-MM-DD, inclusive. Without from, the window
   *     starts today
   *   max_age (integer): Serve a stored answer only when it was read at most this many
   *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
   *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
   *     refresh=true. Any other value is 400 invalid_max_age
   */
  events(params?: EventsParams): Promise<Record<string, any>>;
}
