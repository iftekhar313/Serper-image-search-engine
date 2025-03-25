<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Search Results</title>
    <style>
        :root {
            --bg-color-light: #f1f3f4;
            --bg-color-dark: #181818;
            --text-color-light: #000;
            --text-color-dark: #fff;
            --card-bg-light: #fff;
            --card-bg-dark: #242424;
            --card-shadow-light: rgba(0, 0, 0, 0.1);
            --card-shadow-dark: rgba(0, 0, 0, 0.5);
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color-light);
            color: var(--text-color-light);
            transition: background-color 0.3s, color 0.3s;
        }
        body.dark-mode {
            background-color: var(--bg-color-dark);
            color: var(--text-color-dark);
        }

        .header {
            background-color: var(--card-bg-light);
            padding: 20px;
            box-shadow: 0 4px 6px var(--card-shadow-light);
            display: flex;
            align-items: center;
            justify-content: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: background-color 0.3s, box-shadow 0.3s;
        }
        body.dark-mode .header {
            background-color: var(--card-bg-dark);
            box-shadow: 0 4px 6px var(--card-shadow-dark);
        }

        .background-design {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 0, 0, 0.4), transparent 70%),
                        radial-gradient(circle, rgba(0, 0, 255, 0.4), transparent 70%),
                        radial-gradient(circle, rgba(0, 255, 0, 0.4), transparent 70%);
            z-index: -1;
            pointer-events: none;
        }

        .search-container {
            width: 100%;
            max-width: 800px;
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 24px;
            padding: 10px;
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            box-shadow: 5px 5px 10px #d1d1d1, -5px -5px 10px #ffffff;
            transition: transform 0.2s;
        }
        .search-container:hover {
            transform: scale(1.02);
        }
        .search-container input {
            flex: 1;
            border: none;
            font-size: 16px;
            padding: 8px;
            outline: none;
            border-radius: 20px;
        }
        .search-container button {
            background: linear-gradient(145deg, #4285F4, #3367d6);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 20px;
            cursor: pointer;
            box-shadow: 5px 5px 10px #294a96, -5px -5px 10px #4e9aff;
            transition: background-color 0.3s, transform 0.2s;
        }
        .search-container button:hover {
            background: linear-gradient(145deg, #3367d6, #294a96);
            transform: translateY(-3px);
        }
        .content {
            max-width: 800px;
            margin: 20px auto;
            padding: 10px;
        }
        .image-card {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 12px;
            background: var(--card-bg-light);
            box-shadow: 5px 5px 15px var(--card-shadow-light);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        body.dark-mode .image-card {
            background: var(--card-bg-dark);
            box-shadow: 5px 5px 15px var(--card-shadow-dark);
        }
        .image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px var(--card-shadow-light);
        }
        body.dark-mode .image-card:hover {
            box-shadow: 0 10px 20px var(--card-shadow-dark);
        }
        .image-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }
        .image-info {
            flex: 1;
        }
        .image-info h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }
        .image-info h3 a {
            text-decoration: none;
            color: #4285F4;
            transition: color 0.2s;
        }
        .image-info h3 a:hover {
            color: #3367d6;
        }
        .image-info p {
            margin: 5px 0;
            color: #555;
            font-size: 14px;
        }
        .image-info a {
            text-decoration: none;
            color: #4285F4;
        }
        .image-info a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
        }

        .toggle-mode {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #4285F4;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="background-design"></div>
    <div class="header">
        <div class="search-container">
            <form method="POST" action="/search-images" style="display: flex; width: 100%;">
                @csrf
                <input type="text" name="query" placeholder="Search images..." value="{{ old('query') }}" required>
                <button type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="content">
        <!-- Display error if there is one -->
        @if(isset($error))
            <div class="error-message">
                {{ $error }}
            </div>
        @endif

        <!-- Display the images if available -->
        @if(isset($images) && !empty($images))
            @foreach($images as $result)
                <div class="image-card">
                    <img src="{{ $result['thumbnail'] }}" alt="Image Thumbnail">
                    <div class="image-info">
                        <h3><a href="{{ $result['link'] }}" target="_blank">{{ $result['title'] }}</a></h3>
                        <p><strong>Source:</strong> <a href="{{ $result['serpapi_related_content_link'] }}" target="_blank">{{ $result['source'] }}</a></p>
                        <p><a href="{{ $result['original'] }}" target="_blank">View Full Image</a></p>
                    </div>
                </div>
            @endforeach
        @else
            <p style="text-align: center; color: #555;">No images found for your search.</p>
        @endif
    </div>

    <button class="toggle-mode" onclick="toggleDarkMode()">Toggle Dark Mode</button>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</body>
</html>
