# frozen_string_literal: true

# Unofficial Madrid Cultural Agenda API client for Ruby.
# Not affiliated with Madrid Cultural Agenda. Endpoint reference: https://maviapi.com/apis/madrid-cultural-agenda

require "json"
require "net/http"
require "uri"

module MadridCulturalAgendaSdk
  VERSION = "0.1.0"
  DEMO_KEY = "mvk_test_playground_5f3c1a8d"

  # An error status answered by the API.
  class ApiError < StandardError
    attr_reader :status, :code

    def initialize(status, code, message)
      super("#{status} #{code}: #{message}")
      @status = status
      @code = code
    end
  end

  class Client
    # With no api_key it uses the MAVIAPI_API_KEY environment variable, then the
    # shared demo key.
    def initialize(api_key: nil, base_url: nil, timeout: 120)
      given = ->(*values) { values.find { |value| value && !value.empty? } }
      @api_key = given.call(api_key, ENV["MAVIAPI_API_KEY"], DEMO_KEY)
      root = given.call(base_url, ENV["MAVIAPI_BASE_URL"], "https://api.maviapi.com")
      @base_url = root.sub(%r{/+\z}, "") + "/v1/sites/madrid-cultural-agenda"
      @timeout = timeout
    end

    # Cultural events of Madrid's city agenda whose date range overlaps a window, ordered
    # by start date then id, in pages.
    #
    # Events already running when the window starts are included. Also returns the total
    # for the query, the page count and whether another page exists. The city publishes
    # its agenda about 100 days ahead, so windows further out return only what it already
    # lists.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   days (integer): window from today (Madrid time) through today + days; 0 = today
    #     only. Ignored when from or to is given
    #   page (integer): page number, from 1
    #   page_size (integer): events per page, 1 to 200 (default 50)
    #   category (string): activity type, a top-level type (includes its subtypes) or a
    #     subtype such as Musica/Flamenco. Case and accents do not matter. An unknown type
    #     is an error listing the known ones
    #   from (string): window start date YYYY-MM-DD; overrides days. Alone, the window
    #     is that single day
    #   to (string): window end date YYYY-MM-DD, inclusive. Without from, the window
    #     starts today
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def events(**params)
      get("/events", params, %w[])
    end

    private

    def get(path, params, required)
      params = params.transform_keys(&:to_s)
      missing = required.find { |name| params[name].nil? }
      raise ArgumentError, "missing required parameter: #{missing}" if missing

      query = {}
      params.each do |name, value|
        next if value.nil?

        token = "{#{name}}"
        if path.include?(token)
          path = path.sub(token, URI.encode_www_form_component(value.to_s).gsub("+", "%20"))
        else
          query[name] = value.to_s
        end
      end
      uri = URI(@base_url + path)
      uri.query = URI.encode_www_form(query) unless query.empty?
      request = Net::HTTP::Get.new(uri)
      request["Authorization"] = "Bearer #{@api_key}"
      request["Accept"] = "application/json"
      request["User-Agent"] = "madrid-cultural-agenda-unofficial-sdk/0.1.0 (ruby)"
      response = Net::HTTP.start(uri.hostname, uri.port, use_ssl: uri.scheme == "https", read_timeout: @timeout) do |http|
        http.request(request)
      end
      data = begin
        JSON.parse(response.body.to_s)
      rescue JSON::ParserError
        nil
      end
      return data if response.is_a?(Net::HTTPSuccess)

      detail = data.is_a?(Hash) ? data : {}
      raise ApiError.new(response.code.to_i, detail["error"] || "http_error", detail["message"] || response.body.to_s[0, 200])
    end
  end
end
