#include <stdio.h>

int main(int argc, char* argv[]) {
    FILE* file = fopen(argv[1], "w");
    if (!file) return 1;
    fprintf(file, "Hello, %s!\n", argv[2]);
    fclose(file);
    return 0;
}
